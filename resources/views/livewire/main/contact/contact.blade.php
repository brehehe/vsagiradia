<div>
    <main>
        <section class="bg-parallax bg-dark-overlay-4 py-5 py-md-8" style="background:url({{ asset('assets/main/images/bg/09.jpg') }}) no-repeat center center; background-size:cover;">
            <div class="container">
                <div class="row d-flex justify-content-lg-between">
                    <div class="col-12">
                        <!-- Typing text -->
                        <h1 class="display-3 caret-primary">
                            <span class="typed font-heading fw-bold caret-primary text-white-stroke text-primary-shadow" data-type-text="Hello&&Bonjour&&Assalamualaikum&&Guten Tag&&Hola&&Zdravstvuyte"></span>
                        </h1>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row">
                    <!--Address -->
                    <div class="col-md-6 col-lg-6 mb-5 mb-lg-0">
                        <h5 class="mb-4">PT Mediatama Kreatif Solusindo</h5>
                        <p><i class="fad fa-map-marker-alt me-2"></i>Address : Jl. Medayu Utara Gg. 31 No. 73</p>
                        <p><i class="fad fa-phone-alt me-2"></i>Call : +(62) 89616796226</p>
                        <p><i class="fad fa-clock me-2"></i>Support time : Monday - Saturday (07:00 - 17:00)</p>
                        <p><i class="fad fa-envelope me-2"></i>E-Mail : admin@mediatama.info</p>
                    </div>
                    <!--Address -->
                    <div class="col-md-6 col-lg-6 mb-5 mb-lg-0">
                        <h3>Contact us</h3>
                        <p>Get in touch with us to see how we can help you with your project</p>
                        <!-- Form START -->
                        <form class="contact-form form-line mt-5" id="contact-form" name="contactform" method="POST" action="assets/include/contact-action.php">
                            <div>
                                <!-- name -->
                                Hey, my name is
                                <span class="mb-3 d-inline-block">
                                    <input required="" id="con-name" name="name" type="text" class="form-control mb-0 pb-0" placeholder="">
                                </span>
                                <!-- email -->
                                , my email address is
                                <span class="mb-3 d-inline-block">
                                    <input required="" id="con-email" name="email" type="email" class="form-control mb-0 pb-0" placeholder="">
                                </span>
                                <!-- Subject -->
                                , I am contacting you regarding
                                <span class="mb-3 d-inline-block">
                                    <input required="" size="40" id="con-subject" name="subject" type="text" class="form-control mb-0 pb-0" placeholder="">
                                </span>
                                .
                                <br>
                                <!-- Message -->
                                I am looking for:
                                <span class="mb-3 d-block">
                                    <textarea required="" id="con-message" name="message" cols="40" rows="3" class="form-control" placeholder=""></textarea>
                                </span>
                                <!-- submit button -->
                                <div class="text-start">
                                    <button class="btn btn-primary btn-line" type="submit">Knock up the Inbox</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <!-- Row END -->
            </div>
        </section>
    </main>
</div>
