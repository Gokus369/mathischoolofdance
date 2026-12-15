<?php

namespace App\Controllers;

use App\Models\EnquiryModel;

class Enquiry extends BaseController
{
    public const STYLES = ['Bharatanatyam', 'Mohiniyattam', 'Semi-classical', 'Bollywood', 'Workshop / choreography', 'Not sure yet'];
    public const AGES   = ['Child (4-11)', 'Teen (12-17)', 'Adult'];

    public function submit()
    {
        $back = redirect()->to(site_url('/') . '#enquire');

        // Honeypot: real visitors never fill this hidden field.
        if ($this->request->getPost('website')) {
            return $back->with('enquiry_ok', true);
        }

        if (! service('throttler')->check('enq-' . md5($this->request->getIPAddress()), 5, HOUR)) {
            return $back->withInput()->with('enquiry_error', 'Too many messages from your connection. Please try again later or message us on WhatsApp.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[120]',
            'email'       => 'permit_empty|valid_email|max_length[160]',
            'phone'       => 'permit_empty|max_length[40]|regex_match[/^[0-9 +()\-]{6,40}$/]',
            'dance_style' => 'permit_empty|in_list[' . implode(',', self::STYLES) . ']',
            'age_group'   => 'permit_empty|in_list[' . implode(',', self::AGES) . ']',
            'message'     => 'permit_empty|max_length[2000]',
        ];
        $messages = ['phone' => ['regex_match' => 'Please enter a valid phone number.']];

        if (! $this->validate($rules, $messages)) {
            return $back->withInput()->with('enquiry_errors', $this->validator->getErrors());
        }

        // Unpicked choice buttons (and fields a client leaves out) are simply absent.
        $data = $this->validator->getValidated() + array_fill_keys(array_keys($rules), '');
        if (empty($data['email']) && empty($data['phone'])) {
            return $back->withInput()->with('enquiry_errors', ['email' => 'Please give an email or a phone number so we can reply.']);
        }

        model(EnquiryModel::class)->insert([
            'name'        => trim((string) $data['name']),
            'email'       => $data['email'] ?: null,
            'phone'       => $data['phone'] ?: null,
            'dance_style' => $data['dance_style'] ?: null,
            'age_group'   => $data['age_group'] ?: null,
            'message'     => trim((string) $data['message']) ?: null,
            'ip_address'  => $this->request->getIPAddress(),
        ]);

        return $back->with('enquiry_ok', true);
    }
}
