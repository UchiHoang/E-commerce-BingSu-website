<section class="contact-page-area">
    <div class="container">
        <div class="contact-page">
            <div class="row">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h3 class="title mb--10">Chúng tôi rất mong nhận được phản hồi từ bạn.</h3>
                        <form method="POST" action="coming-soon" class="contact-form">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-name">Họ và tên <span class="text-danger ">*</span></label>
                                        <input type="text" name="contact-name" id="contact-name">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-phone">Số điện thoại <span class="text-danger ">*</span></label>
                                        <input type="text" name="contact-phone" id="contact-phone">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-email">E-mail <span class="text-danger ">*</span></label>
                                        <input type="email" name="contact-email" id="contact-email">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="contact-message">Tin nhắn của bạn</label>
                                        <textarea name="contact-message" id="contact-message" cols="1" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group mb--0">
                                        <button name="submit" type="submit" id="submit" class="btn btn-custom">Gửi tin nhắn</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-form-about">
                        <div class="contact-location mb--40">
                            <h4 class="title mb--20">Cửa hàng của chúng tôi</h4>
                            <span class="address mb--20"><?= $dataStoreCustom['address'] ?></span>
                            <span class="phone">Số điện thoại: <?= $dataStoreCustom['phone'] ?></span>
                            <span class="email">Email: <?= $dataStoreCustom['email'] ?></span>
                        </div>
                        <!-- <div class="contact-career mb--40">
                            <h4 class="title mb--20">Nghề nghiệp</h4>
                            <p>Thay vì mua sáu thứ, hãy mua một thứ mà bạn thực sự thích.</p>
                        </div> -->
                        <div class="opening-hour">
                            <h4 class="title mb--20">Giờ mở cửa</h4>
                            <p><?= $dataStoreCustom['open_time'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Google Map Area  -->
        <div class="google-map-wrap ">
            <div class="mapouter">
                <div class="gmap_canvas">
                    <iframe class="w-100 " src="https://maps.google.com/maps?q=Seor%20Bingsu%20Th%C3%A0nh%20Th%C3%A1i&amp;t=&amp;z=10&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>
                </div>
            </div>
        </div>
        <!-- End Google Map Area  -->
    </div>
</section>