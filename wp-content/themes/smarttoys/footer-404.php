<?php wp_footer();?>
<!--Footer start-->
<footer class="footer" style="display: none">
    <a name="footer" id="footer"></a>
    <div class="container">
        <div class="footer__wrapper">
            <div class="footer__description">
                <h3 class="footer__title"><?=pll__('Контакты')?></h3>
                <div class="footer__text">
                    <p>
                        <?=pll__(get_theme_mod('contacts_text'))?>
                    </p>
                </div>
                <div class="footer__phone">
                    <img src="<?=get_template_directory_uri();?>/assets/img/icons/phone-call.svg">
                    <a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>"><?=get_theme_mod('phone')?></a>
                </div>
                <div class="footer__form">
                    <form action="">
                        <input type="text" placeholder="<?=pll__('Ваше имя')?>" required>
                        <input type="text" placeholder="<?=pll__('Номер телефона')?>" class="tel" required>
                        <textarea name="" id="" cols="30" rows="6"
                                  placeholder="<?=pll__('Комментарий (не обязательно)')?>"></textarea>
                        <button type="submit"><?=pll__('Отправить заявку')?></button>
                    </form>
                    <p><?=pll__('Отправляя данную форму вы соглашаетесь на обработку персональных данных.')?></p>
                    <a href="https://icorp.uz" class="icorp">⚡ <?php if(pll_current_language() === 'uz') echo 'iCORP kompaniyasi tomonidan ishlab chiqilgan'; else echo 'Разработано iCORP';?></a>
                </div>
            </div>
            <div class="footer__image">
                <div class="footer__img">
                    <img src="<?= get_theme_mod('footer_image')?>" alt="image.png">
                </div>
                <div class="footer__address">
                    <a href="/">
                        <img src="<?=get_theme_mod('footer_logo')?>" alt="logo.png" width="151" height="36">
                    </a>
                    <p><span><?=pll__('Адрес')?>:</span> <?=pll__(get_theme_mod('address'))?></p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--Footer end-->
<!-- Popup start-->
<div id="popup1" class="overlay">
    <div class="popup">
        <h4><?=pll__('Оформление заказа')?></h4>
        <p><?=pll__('Укажите ваши контактные данные и наши менеджеры свяжутся с Вами в ближайшее время')?></p>
        <form action="" class="popup-form" id="lead-form">
            <input type="text" placeholder="<?=pll__('Ваше имя')?>" required >
            <input type="text" placeholder="<?=pll__('Номер телефона')?>" class="tel" required >
            <button><?=pll__('Оформить заказ')?></button>
        </form>
        <div class="popup-footer">
            <div class="popup-policy">
                <?=pll__('Отправляя данную форму вы соглашаетесь на обработку персональных данных.')?>
            </div>
            <div class="popup-ask">
                <div class="popup-ask-text">
                    <?=pll__('Возникли вопросы?')?>
                </div>
                <div class="popup-ask-phone"><a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>"><?=get_theme_mod('phone')?></a></div>
            </div>
        </div>
    </div>
</div>
<!-- Popup end-->
<!-- Popup success start-->
<div id="popup-success" class="overlay">
    <div class="popup" style="display: flex; flex-direction: column">
        <h4><?=pll__('Заявка успешно отправлена!')?></h4>
        <p><?=pll__('Скоро мы с вами свяжемся, пожалуйста, ожидайте.')?></p>
        <img src="<?=get_template_directory_uri()?>/assets/img/icons/check-popup.svg" alt="" style="width: 105px;height: 105px;margin: 40px auto 80px auto;">
        <div class="popup-footer" style="margin-left: auto;">
            <div class="popup-ask">
                <div class="popup-ask-text" style="margin-bottom: 10px; text-align: right">
                    <?=pll__('Возникли вопросы?')?>
                </div>
                <div class="popup-ask-phone"><a href="tel:<?=str_replace([' ', '(', ')', '-'], '', get_theme_mod('phone'))?>"><?=get_theme_mod('phone')?></a></div>
            </div>
        </div>
    </div>
</div>
<!-- Popup success end-->
</body>
</html>