<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-7"><img class="bg-img-cover bg-center" src="{{ asset('assets/admin/images/login/2.jpg') }}" alt="wallpaper"></div>
            <div class="col-xl-5 p-0">
                <div class="login-card">
                    <form class="theme-form login-form" wire:submit.prevent="login">
                        <h4>Login</h4>
                        <h6>Welcome back! Log in to your account.</h6>
                        <div class="form-group">
                            <label>Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-duotone fa-envelope"></i></span>
                                <input class="form-control" type="email" wire:model.defer="email" placeholder="random@gmail.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-duotone fa-key"></i></span>
                                <input class="form-control" type="password" wire:model.defer="password" placeholder="*********">
                                <div class="show-hide"><span class="show"> </span></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="d-block" for="rememberme">
                                <input class="checkbox_animated" id="rememberme" type="checkbox" wire:model.defer="remember" value="true"> Remember Me
                            </label>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary btn-block" type="submit">Sign in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
