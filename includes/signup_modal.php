<div class="modal fade" id="signup-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Signup</h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <form id="signup-form"
                      method="POST"
                      action="signup.php">

                    <!-- Full Name -->

                    <div class="form-group">
                        <label for="signup-full-name">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="signup-full-name"
                            name="full_name"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>


                    <!-- Email -->

                    <div class="form-group">
                        <label for="signup-email">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="signup-email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                    </div>


                    <!-- Phone -->

                    <div class="form-group">
                        <label for="signup-phone">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            class="form-control"
                            id="signup-phone"
                            name="phone"
                            placeholder="Enter your phone number"
                            maxlength="10"
                            required
                        >
                    </div>


                    <!-- Gender -->

                    <div class="form-group">

                        <label>
                            Gender
                        </label>

                        <div>

                            <label class="mr-3">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="male"
                                    required
                                >
                                Male
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="gender"
                                    value="female"
                                    required
                                >
                                Female
                            </label>

                        </div>

                    </div>


                    <!-- College -->

                    <div class="form-group">

                        <label for="signup-college">
                            College Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="signup-college"
                            name="college_name"
                            placeholder="Enter your college name"
                            required
                        >

                    </div>


                    <!-- Password -->

                    <div class="form-group">

                        <label for="signup-password">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="signup-password"
                            name="password"
                            placeholder="Enter password"
                            minlength="6"
                            required
                        >

                    </div>


                    <!-- Submit -->

                    <button
                        type="submit"
                        class="btn btn-primary btn-block"
                        id="signup-submit"
                    >
                        Signup
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>