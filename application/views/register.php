<div class="container">
<style>
            body {
                background: #f8f9fa;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                font-family: Arial, sans-serif;
            }
            .card {
                border-radius: 1rem;
                padding: 2rem;
                width: 600px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                background-color: #f8f9fa;
            }
</style>
    <div class="card o-hidden border-0 shadow-lg my-5 col-lg-7 mx-auto">
        <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
                <div class="col-lg">
                    <div class="p-5">
                        <div class="">
                            <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            <p>Enter your information to register your account</p>
                        </div>
                        <form class="user" method="POST" action="<?= base_url('Welcome/register'); ?>">

                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="namauser" name="namauser" placeholder="Nama Laundry" value="<?= set_value('namauser'); ?>">
                                <?= form_error('namauser', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="alamat" name="alamat" placeholder="Alamat Laundry" value="<?= set_value('alamat'); ?>">
                                <?= form_error('alamat', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="notel" name="notel" placeholder="No Telephone" value="<?= set_value('notel'); ?>">
                                <?= form_error('notel', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="email" name="email" placeholder="Email Address" value="<?= set_value('email'); ?>">
                                <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                            </div>
                            <div class=" form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <input type="password" class="form-control form-control-user" id="password1" name="password1" placeholder="Password">
                                    <?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="col-sm-6">
                                    <input type="password" class="form-control form-control-user" id="password2" name="password2" placeholder="Repeat Password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                Register 
                            </button>

                        </form>
                        <hr>

                        <div class="text-center">
                            <a class="small" href="<?= base_url('form_login') ?>">Already have an account? Login!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>