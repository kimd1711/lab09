<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Các thông báo lỗi xác thực
    |--------------------------------------------------------------------------
    |
    | Dưới đây là các thông báo lỗi mặc định của Laravel cho Validation.
    | Bạn có thể tùy chỉnh lại theo mong muốn hoặc thêm mới bên dưới.
    |
    */

    'accepted'             => ':attribute phải được chấp nhận.',
    'active_url'           => ':attribute không phải là một URL hợp lệ.',
    'after'                => ':attribute phải là một ngày sau :date.',
    'alpha'                => ':attribute chỉ được chứa chữ cái.',
    'alpha_dash'           => ':attribute chỉ được chứa chữ cái, số, gạch ngang và gạch dưới.',
    'alpha_num'            => ':attribute chỉ được chứa chữ cái và số.',
    'array'                => ':attribute phải là một mảng.',
    'before'               => ':attribute phải là một ngày trước :date.',
    'between'              => [
        'numeric' => ':attribute phải nằm trong khoảng :min đến :max.',
        'file'    => ':attribute phải có dung lượng từ :min đến :max kilobytes.',
        'string'  => ':attribute phải có độ dài từ :min đến :max ký tự.',
        'array'   => ':attribute phải có từ :min đến :max phần tử.',
    ],
    'boolean'              => ':attribute phải là true hoặc false.',
    'confirmed'            => 'Xác nhận :attribute không khớp.',
    'current_password'     => 'Mật khẩu hiện tại không đúng.',
    'date'                 => ':attribute không phải là ngày hợp lệ.',
    'date_equals'          => ':attribute phải là ngày bằng với :date.',
    'email'                => ':attribute phải là địa chỉ email hợp lệ.',
    'ends_with'            => ':attribute phải kết thúc bằng một trong các giá trị: :values.',
    'file'                 => ':attribute phải là một tệp tin.',
    'filled'               => ':attribute không được để trống.',
    'gt'                   => [
        'numeric' => ':attribute phải lớn hơn :value.',
        'file'    => ':attribute phải lớn hơn :value kilobytes.',
        'string'  => ':attribute phải dài hơn :value ký tự.',
        'array'   => ':attribute phải có nhiều hơn :value phần tử.',
    ],
    'gte'                  => [
        'numeric' => ':attribute phải lớn hơn hoặc bằng :value.',
        'file'    => ':attribute phải lớn hơn hoặc bằng :value kilobytes.',
        'string'  => ':attribute phải dài hơn hoặc bằng :value ký tự.',
        'array'   => ':attribute phải có ít nhất :value phần tử.',
    ],
    'image'                => ':attribute phải là hình ảnh.',
    'in'                   => ':attribute không hợp lệ.',
    'integer'              => ':attribute phải là số nguyên.',
    'max'                  => [
        'numeric' => ':attribute không được lớn hơn :max.',
        'file'    => ':attribute không được vượt quá :max KB.',
        'string'  => ':attribute không được vượt quá :max ký tự.',
        'array'   => ':attribute không được có nhiều hơn :max phần tử.',
    ],
    'mimes'                => ':attribute phải có định dạng: :values.',
    'min'                  => [
        'numeric' => ':attribute tối thiểu là :min.',
        'file'    => ':attribute phải có ít nhất :min KB.',
        'string'  => ':attribute phải có ít nhất :min ký tự.',
        'array'   => ':attribute phải có ít nhất :min phần tử.',
    ],
    'not_in'               => ':attribute không hợp lệ.',
    'numeric'              => ':attribute phải là số.',
    'regex'                => 'Định dạng :attribute không hợp lệ.',
    'required'             => ':attribute là bắt buộc.',
    'required_if'          => ':attribute là bắt buộc khi :other có giá trị :value.',
    'same'                 => ':attribute và :other phải giống nhau.',
    'size'                 => [
        'numeric' => ':attribute phải bằng :size.',
        'file'    => ':attribute phải có dung lượng :size KB.',
        'string'  => ':attribute phải dài :size ký tự.',
        'array'   => ':attribute phải chứa :size phần tử.',
    ],
    'string'               => ':attribute phải là chuỗi ký tự.',
    'unique'               => ':attribute đã tồn tại.',
    'uploaded'             => ':attribute tải lên thất bại.',
    'url'                  => ':attribute không phải là URL hợp lệ.',

    /*
    |--------------------------------------------------------------------------
    | Tùy chỉnh thông báo theo thuộc tính
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'email' => [
            'required' => 'Vui lòng nhập địa chỉ email.',
            'email' => 'Địa chỉ email không hợp lệ.',
        ],
        'password' => [
            'required' => 'Vui lòng nhập mật khẩu.',
            'min' => 'Mật khẩu phải có ít nhất :min ký tự.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Việt hoá tên các trường (attributes)
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => 'Tên người dùng',
        'email' => 'Địa chỉ email',
        'password' => 'Mật khẩu',
        'title' => 'Tiêu đề',
        'body' => 'Nội dung',
        'image' => 'Ảnh minh hoạ',
    ],

];
