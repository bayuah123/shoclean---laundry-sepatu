<div class="container-fluid">
    <div class="container rounded shadow rounded bg-white mt-5">
        <div class="row">
            <div class="col-md-4 border-right p-2 py-4">
                <?php if ($user->role_id == 1): ?>
                <div class="d-flex flex-column ml-3">
                    <h6 class="mb-0 font-weight-bold text-primary">🌟 Pro Account</h6>
                    <span class="text-muted">Your account is now Pro!</span>
                    <div class="mt-2">
                        <span class="badge badge-success">Exclusive Features</span>
                    </div>
                </div>
                <?php endif; ?>
                <div class="d-flex flex-column align-items-center text-center p-3">
                    <img class="rounded-circle mt-5" src="assets/img/profile.png" width="90">
                    <span class="font-weight-bold"><?= $user->namauser; ?></span>
                    <span class="text-black-50"><?= $user->email; ?></span>
                    <span class="font-weight-bold badge badge-info"><?= $user->role_id == 1 ? 'Bisnis Owner' : 'User'; ?></span>
                </div>
            </div>
            <div class="col-md-8">
                <div class="p-4 py-5">
                    <?php if($this->session->flashdata('message')): ?>
                        <div class="alert alert-success" role="alert">
                            <?= $this->session->flashdata('message'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex flex-row align-items-center back">
                            <i class="fa fa-long-arrow-left mr-2"></i>
                            <h6 class="mb-0 text-primary">Profile</h6>
                        </div>
                    </div>
                    <form action="<?= base_url('profile/update_profile'); ?>" method="post">
                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <span>Nama Lengkap</span>
                                <input type="text" id="namauser" name="namauser" class="form-control form-control-user" placeholder="First Name" value="<?= $user->namauser; ?>">
                                <?= form_error('namauser', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <span>Email</span>
                                <input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Email" value="<?= $user->email; ?>">
                                <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <span>No Telephone</span>
                                <input type="text" class="form-control form-control-user" id="notel" name="notel" placeholder="No Telephone" value="<?= $user->notel; ?>">
                                <?= form_error('notel', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12 mb-3">
                                <span>Alamat</span>
                                <input type="text" class="form-control form-control-user" id="alamat" name="alamat" placeholder="Address" value="<?= $user->alamat; ?>">
                                <?= form_error('alamat', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                        </div>
                        <div class="mt-4 text-right">
                            <button class="btn btn-primary profile-button" type="submit">Save Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
