<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'attributeを承認してください。',
    'accepted_if' => ':otherが:valueの場合、:attributeを承認してください。',
    'active_url' => ':attributeが有効なURLではありません。',
    'after' => ':attributeは、:dateより後の日付を指定してください。',
    'after_or_equal' => ':attributeは、:date以降の日付を指定してください。',
    'alpha' => ':attributeは、アルファベットのみが利用できます。',
    'alpha_dash' => ':attributeアルファベットと数字、ダッシュ(-)及び下線(_)のみが利用できます。',
    'alpha_num' => ':attributeは、アルファベットと数字のみが利用できます。',
    'array' => ':attributeは、配列でなければなりません。',
    'before' => ':attributeは、:dateより前の日付をご利用ください。',
    'before_or_equal' => ':attributeは、:dateまたはそれ以前の日付をご利用ください。',
    'between' => [
        'numeric' => ':attributeは、:minから:maxの間で指定してください。',
        'file' => ':attributeは、:minから:max kBの間で指定してください。',
        'string' => ':attributeは、:minから:max文字の間で指定してください。',
        'array' => ':attributeは、:minから:max個の間で指定してください。',
    ],
    'boolean' => ':attributeは、trueかfalseを指定してください。',
    'confirmed' => ':attributeと、確認フィールドとが一致していません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attributeには、有効な日付を指定してください。',
    'date_equals' => ':attributeには、:dateと同じ日付を指定してください。',
    'date_format' => ':attributeは:format形式で指定してください。',
    'different' => ':attributeと:otherは異なる必要があります。',
    'digits' => ':attributeは:digits桁で指定してください。',
    'digits_between' => ':attributeは:min桁から:max桁の間で指定してください。',
    'dimensions' => ':attributeには無効な画像サイズが指定されています。',
    'distinct' => ':attributeフィールドに重複した値があります。',
    'email' => ':attributeは有効なメールアドレスではありません。',
    'ends_with' => ':attributeは、:valuesのいずれかで終わる必要があります。',
    'enum' => '選択された :attribute は無効です。',
    'exists' => '選択された :attribute は無効です。',
    'file' => ':attributeはファイルである必要があります。',
    'filled' => ':attributeフィールドには値が必要です。',
    'gt' => [
        'numeric' => ':attributeには:valueより大きな値を指定してください。',
        'file' => ':attributeは:value kBより大きなファイルを指定してください。',
        'string' => ':attributeは:value文字より多く指定してください。',
        'array' => ':attributeは:value個より多く指定してください。',
    ],
    'gte' => [
        'numeric' => ':attributeは:value以上を指定してください。',
        'file' => ':attributeは:value kB以上を指定してください。',
        'string' => ':attributeは:value文字以上を指定してください。',
        'array' => ':attributeは:value個以上を指定してください。',
    ],
    'image' => ':attributeは画像である必要があります。',
    'in' => '選択された :attribute は正しくありません。',
    'in_array' => ':attributeフィールドは:otherに存在しません。',
    'integer' => ':attributeは整数でなければなりません。',
    'ip' => ':attributeは有効なIPアドレスである必要があります。',
    'ipv4' => ':attributeは有効なIPv4アドレスである必要があります。',
    'ipv6' => ':attributeは有効なIPv6アドレスである必要があります。',
    'json' => ':attributeは有効なJSON文字列である必要があります。',
    'lt' => [
        'numeric' => ':attributeには:valueより小さな値を指定してください。',
        'file' => ':attributeは:value kBより小さなファイルを指定してください。',
        'string' => ':attributeは:value文字より少なく指定してください。',
        'array' => ':attributeは:value個より少なく指定してください。',
    ],
    'lte' => [
        'numeric' => ':attributeは:value以下を指定してください。',
        'file' => ':attributeは:value kB以下を指定してください。',
        'string' => ':attributeは:value文字以下を指定してください。',
        'array' => ':attributeは:value個以下を指定してください。',
    ],
    'mac_address' => ':attribute must be a valid MAC address.',
    'max' => [
        'numeric' => ':attributeは:max以下で指定してください。',
        'file' => ':attributeは:max kB以下で指定してください。',
        'string' => ':attributeは:max文字以下で指定してください。',
        'array' => ':attributeは:max個以下で指定してください。',
    ],
    'mimes' => ':attributeは:typeタイプのファイルでなければなりません。',
    'mimetypes' => ':attributeは:typeタイプのファイルでなければなりません。',
    'min' => [
        'numeric' => ':attributeは:min以上で指定してください。',
        'file' => ':attributeは:min kB以上で指定してください。',
        'string' => ':attributeは:min文字以上で指定してください。',
        'array' => ':attributeは:min個以上で指定してください。',
    ],
    'multiple_of' => ':attributeは:valueの倍数でなければなりません。',
    'not_in' => '選択された :attribute は正しくありません。',
    'not_regex' => ':attributeの形式は無効です。',
    'numeric' => ':attributeは数字でなければなりません。',
    'password' => 'パスワードが正しくありません。',
    'present' => ':attributeフィールドが存在している必要があります。',
    'prohibited' => ':attributeフィールドは禁止されています。',
    'prohibited_if' => ':attributeフィールドは:otherが:valueのとき禁止されています。',
    'prohibited_unless' => ':attributeフィールドは:otherが:valuesに含まれないとき禁止されています。',
    'prohibits' => ':attributeフィールドは:otherが存在しないことを禁止します。',
    'regex' => ':attributeの形式は無効です。',
    'required' => ':attributeフィールドは必須です。',
    'required_array_keys' => ':attributeフィールドには、:valuesのキーが含まれている必要があります。',
    'required_if' => ':attributeフィールドは:otherが:valueの場合に必須です。',
    'required_unless' => ':attributeフィールドは:otherが:valuesに含まれない場合に必須です。',
    'required_with' => ':attributeフィールドは:valuesが存在する場合に必須です。',
    'required_with_all' => ':attributeフィールドは:valuesが存在する場合に必須です。',
    'required_without' => ':attributeフィールドは:valuesが存在しない場合に必須です。',
    'required_without_all' => ':attributeフィールドは:valuesが存在しない場合に必須です。',
    'same' => ':attributeと:otherは一致している必要があります。',
    'size' => [
        'numeric' => ':attributeは:sizeで指定してください。',
        'file' => ':attributeは:sizeキロバイトで指定してください。',
        'string' => ':attributeは:size文字で指定してください。',
        'array' => ':attributeは:size個の要素を含んでいなければなりません。',
    ],
    'starts_with' => ':attributeは:valuesのいずれかで始まらなければなりません。',
    'string' => ':attributeは文字列でなければなりません。',
    'timezone' => ':attributeは有効なタイムゾーンでなければなりません。',
    'unique' => ':attributeは既に使用されています。',
    'uploaded' => ':attributeのアップロードに失敗しました。',
    'url' => ':attributeは有効なURLでなければなりません。',
    'uuid' => ':attributeは有効なUUIDでなければなりません。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        '属性名' => [
            'ルール名' => 'カスタムメッセージ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
