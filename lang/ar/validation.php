<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صحيحاً.',
    'integer' => 'حقل :attribute يجب أن يكون عدداً صحيحاً.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'confirmed' => 'تأكيد :attribute غير متطابق.',
    'unique' => ':attribute مستخدم مسبقاً.',
    'exists' => ':attribute المختار غير صحيح.',
    'in' => ':attribute المختار غير صحيح.',
    'image' => 'حقل :attribute يجب أن يكون صورة.',
    'mimes' => 'حقل :attribute يجب أن يكون من نوع: :values.',
    'min' => [
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
    ],
    'max' => [
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'file' => 'حجم :attribute يجب ألا يزيد عن :max كيلوبايت.',
    ],
    'password' => [
        'letters' => ':attribute يجب أن تحتوي على حرف واحد على الأقل.',
        'numbers' => ':attribute يجب أن تحتوي على رقم واحد على الأقل.',
    ],

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الجوال',
        'password' => 'كلمة المرور',
        'price' => 'السعر',
    ],
];