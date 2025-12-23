<?php

return [

    // General profile messages
    'profile_not_found' => 'Profile not found.',
    'profile_fetched' => 'Profile data fetched successfully.',
    'profile_updated' => 'Profile updated successfully.',
    'profiles_fetched' => 'All profiles fetched successfully.',
    'unauthorized' => 'You do not have permission to access this data.',

    // Validation messages (FormRequest)
    'validation' => [
        'phone_string' => 'The phone must be a string.',
        'phone_max' => 'The phone may not be greater than 20 characters.',
        'address_string' => 'The address must be a string.',
        'address_max' => 'The address may not be greater than 255 characters.',
        'avatar_image' => 'The avatar must be a valid image.',
        'avatar_max' => 'The avatar may not be greater than 2 MB.',
        'bio_string' => 'The bio must be a string.',

    ],
];
