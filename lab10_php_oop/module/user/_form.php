<?php
// Fungsi bersama untuk form tambah dan ubah (memakai class Form).

function ambilInputUser()
{
    $nama  = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    return [
        "nama"  => is_string($nama) ? trim($nama) : "",
        "email" => is_string($email) ? trim($email) : "",
    ];
}

function validasiUser(array $v)
{
    $err = [];
    if ($v["nama"] === "" || mb_strlen($v["nama"]) > 100) {
        $err["nama"] = "Nama wajib diisi (maksimal 100 karakter).";
    }
    if (!filter_var($v["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($v["email"]) > 120) {
        $err["email"] = "Format email tidak valid.";
    }
    return $err;
}

function buatFormUser($submit, array $values, array $errors)
{
    $form = new Form("", $submit);   // action kosong = kirim ke URL yang sedang dibuka
    $form->addHidden("csrf_token", Helper::csrfToken());
    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
    $form->addField("email", "Email", "email", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
