<?php

namespace App\Controllers;

use App\Models\ReviewModel;

/** Reviews left on the home page. They stay hidden until approved in the admin. */
class Review extends BaseController
{
    public function submit()
    {
        $back = redirect()->to(site_url('/') . '#reviews');

        // Honeypot: real visitors never fill this hidden field.
        if ($this->request->getPost('website')) {
            return $back->with('review_ok', true);
        }

        if (! service('throttler')->check('rev-' . md5($this->request->getIPAddress()), 3, HOUR)) {
            return $back->withInput()->with('review_error', 'Too many reviews from your connection. Please try again later.');
        }

        $rules = [
            'rating'   => 'required|in_list[1,2,3,4,5]',
            'name'     => 'required|min_length[2]|max_length[80]',
            'relation' => 'permit_empty|in_list[' . implode(',', ReviewModel::RELATIONS) . ']',
            'body'     => 'required|min_length[10]|max_length[1200]',
            'email'    => 'permit_empty|valid_email|max_length[190]',
            'consent'  => 'required',
        ];
        $messages = [
            'rating'  => ['required' => 'Please choose a star rating.', 'in_list' => 'Please choose a star rating.'],
            'body'    => ['required' => 'Please write a few words about your experience.', 'min_length' => 'Please write a little more (at least 10 characters).'],
            'name'    => ['required' => 'Please enter your name.', 'min_length' => 'Please enter your name.'],
            'consent' => ['required' => 'Please tick the box so we can show your review.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return $back->withInput()->with('review_errors', $this->validator->getErrors());
        }

        $d = $this->validator->getValidated();
        model(ReviewModel::class)->insert([
            'name'         => trim((string) $d['name']),
            'relation'     => ($d['relation'] ?? '') ?: null,
            'rating'       => (int) $d['rating'],
            'body'         => trim((string) $d['body']),
            'source'       => 'website',
            'email'        => ($d['email'] ?? '') ?: null,
            'review_date'  => date('Y-m-d'),
            'is_published' => 0,
            'ip_address'   => $this->request->getIPAddress(),
        ]);

        return $back->with('review_ok', true);
    }
}
