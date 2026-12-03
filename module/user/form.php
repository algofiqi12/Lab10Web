<?php
// module/user/form.php - membangun object Form untuk tambah & ubah (memakai class Form)
function buatFormUser(array $data, array $error, bool $modeEdit): Form {
    $form = new Form('', $modeEdit ? 'Simpan Perubahan' : 'Simpan');
    $form->addHidden('csrf', csrfToken());
    $form->addField('nama', 'Nama', 'text', [], ['required' => true, 'maxlength' => 100]);
    $form->addField('email', 'Email', 'email', [], ['required' => true, 'maxlength' => 100]);
    $form->addField('password', 'Password', 'password', [], [
        'required' => !$modeEdit,
        'hint'     => $modeEdit ? 'Kosongkan jika password tidak diubah.' : 'Minimal 6 karakter.',
    ]);
    $form->addField('alamat', 'Alamat', 'textarea', [], ['rows' => 3]);
    $form->setValues($data);
    $form->setErrors($error);
    $form->setCancel(url('user/index'));
    return $form;
}
