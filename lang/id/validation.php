<?php

return [
    'required'       => ':attribute wajib diisi.',
    'string'         => ':attribute harus berupa teks.',
    'numeric'        => ':attribute harus berupa angka.',
    'date'           => ':attribute bukan tanggal yang valid.',
    'email'          => ':attribute harus berupa alamat email yang valid.',
    'unique'         => ':attribute sudah digunakan.',
    'in'             => ':attribute yang dipilih tidak valid.',
    'digits_between' => ':attribute harus terdiri dari :min sampai :max digit.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string'  => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string'  => ':attribute minimal :min karakter.',
    ],

    'attributes' => [
        'judul'      => 'Judul',
        'penulis'    => 'Penulis',
        'harga'      => 'Harga',
        'tgl_terbit' => 'Tanggal terbit',
        'nama'       => 'Nama',
        'divisi'     => 'Divisi',
        'gaji'       => 'Gaji',
        'tgl_masuk'  => 'Tanggal masuk',
        'no_hp'      => 'Nomor HP',
        'email'      => 'Email',
    ],
];