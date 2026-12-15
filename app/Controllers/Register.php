<?php

namespace App\Controllers;

use App\Models\RegistrationModel as R;

/** Public class registration form: /register (optionally ?class=<slug>). */
class Register extends BaseController
{
    public function index(): string
    {
        $slug     = (string) $this->request->getGet('class');
        $selected = old('class_name') ?? (R::CLASSES[$slug] ?? '');

        return view('site/register', [
            'selected' => $selected,
            'meta'     => [
                'title'       => 'Register for classes | ' . setting('school_name'),
                'description' => 'Register for Bharatanatyam, Mohiniyattam, Semi-classical or Bollywood classes at ' . setting('school_name') . ' in the UK. Children, teens and adults welcome.',
                'canonical'   => site_url('register'),
            ],
        ]);
    }

    public function submit()
    {
        $back = redirect()->to(site_url('register') . '#form');

        // Honeypot: real visitors never fill this hidden field.
        if ($this->request->getPost('website')) {
            return redirect()->to(site_url('register') . '#form')->with('reg_done', ['name' => '', 'class' => '']);
        }

        if (! service('throttler')->check('reg-' . md5($this->request->getIPAddress()), 5, HOUR)) {
            return $back->withInput()->with('reg_error', 'Too many registrations from your connection. Please try again later or message us on WhatsApp.');
        }

        $in = static fn (array $list) => 'in_list[' . implode(',', $list) . ']';
        $rules = [
            'class_name'     => 'required|' . $in(R::CLASSES),
            'level'          => 'required|' . $in(R::LEVELS),
            'format'         => 'required|' . $in(R::FORMATS),
            'student_name'   => 'required|min_length[2]|max_length[120]',
            'date_of_birth'  => 'required|valid_date[Y-m-d]',
            'guardian_name'  => 'permit_empty|min_length[2]|max_length[120]',
            'email'          => 'required|valid_email|max_length[160]',
            'phone'          => 'required|max_length[40]|regex_match[/^[0-9 +()\-]{6,40}$/]',
            'location'       => 'permit_empty|max_length[120]',
            'preferred_days' => 'permit_empty',
            'preferred_time' => 'permit_empty|' . $in(R::TIMES),
            'heard_from'     => 'permit_empty|' . $in(R::HEARD),
            'notes'          => 'permit_empty|max_length[2000]',
            'consent'        => 'required',
        ];
        $messages = [
            'class_name'    => ['required' => 'Please choose a class.', 'in_list' => 'Please choose a class.'],
            'level'         => ['required' => 'Please choose a level.'],
            'format'        => ['required' => 'Please choose how you would like to attend.'],
            'student_name'  => ['required' => "Please enter the student's name."],
            'date_of_birth' => ['required' => 'Please enter a date of birth.', 'valid_date' => 'Please enter a valid date of birth.'],
            'email'         => ['required' => 'Please enter an email address.', 'valid_email' => 'Please enter a valid email address.'],
            'phone'         => ['required' => 'Please enter a phone number.', 'regex_match' => 'Please enter a valid phone number.'],
            'consent'       => ['required' => 'Please agree so that we can contact you about classes.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return $back->withInput()->with('reg_errors', $this->validator->getErrors());
        }
        $d = $this->validator->getValidated() + array_fill_keys(array_keys($rules), '');

        // Date of birth must be a real past date for someone aged 3 to 100.
        $age = R::age($d['date_of_birth']);
        if ($d['date_of_birth'] > date('Y-m-d') || $age < 3 || $age > 100) {
            return $back->withInput()->with('reg_errors', ['date_of_birth' => 'Students need to be at least 3 years old. Please check the date of birth.']);
        }
        if ($age < 18 && trim((string) ($d['guardian_name'] ?? '')) === '') {
            return $back->withInput()->with('reg_errors', ['guardian_name' => 'For students under 18, please give a parent or guardian name.']);
        }

        $days = array_values(array_intersect(R::DAYS, (array) $this->request->getPost('preferred_days')));

        model(R::class)->insert([
            'class_name'     => $d['class_name'],
            'level'          => $d['level'],
            'format'         => $d['format'],
            'student_name'   => trim($d['student_name']),
            'date_of_birth'  => $d['date_of_birth'],
            'guardian_name'  => $age < 18 ? trim((string) $d['guardian_name']) : (trim((string) ($d['guardian_name'] ?? '')) ?: null),
            'email'          => $d['email'],
            'phone'          => $d['phone'],
            'location'       => trim((string) ($d['location'] ?? '')) ?: null,
            'preferred_days' => $days ? implode(', ', $days) : null,
            'preferred_time' => $d['preferred_time'] ?: null,
            'heard_from'     => $d['heard_from'] ?: null,
            'notes'          => trim((string) ($d['notes'] ?? '')) ?: null,
            'photo_consent'  => $this->request->getPost('photo_consent') ? 1 : 0,
            'status'         => 'new',
            'ip_address'     => $this->request->getIPAddress(),
        ]);

        return $back->with('reg_done', ['name' => trim($d['student_name']), 'class' => $d['class_name']]);
    }
}
