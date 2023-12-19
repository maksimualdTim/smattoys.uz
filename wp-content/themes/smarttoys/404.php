<?php get_header('404')?>
    <div class="container" style="position: relative;top: 50%;transform: translateY(-50%);">
        <h1 style="font-size: 60px; width: 300px;margin: 0 auto; text-align: center;color: var(--red-accent-color)">404</h1>
        <h3 style="margin-top: 35px;text-align: center">Страница не найдена</h3>
        <a href="<?=home_url()?>" style="padding: 12px 30px;background-color: var(--red-accent-color);border-radius: 5px;color: white;position: relative;display: inline-block;left: 50%;transform: translateX(-50%);margin-top: 40px;">На главную</a>
    </div>
<?php get_footer('404')?>