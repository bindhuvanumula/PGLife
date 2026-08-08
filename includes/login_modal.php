<div class="modal fade" id="login-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Login</h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <form id="login-form"
                      method="POST"
                      action="login.php">

                    <div class="form-group">
                        <label for="login-email">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="login-email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="login-password">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="login-password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-block"
                        id="login-submit"
                    >
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>