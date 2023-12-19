<form
        style="margin-bottom: 0;"
        class="search-form"
        role="search"
        method="get"
        id="searchform"
        action="<?= home_url('/') ?>"
>
    <input type="text" class="header__nav-input" placeholder="<?=pll__('Развивающие игрушки...')?>" name="s" id="s" autocomplete="off">
    <div class="header__nav-search">
        <a href="#" onclick="document.getElementById('searchform').submit(); return false;">
            <span><?=pll__('Найти')?></span>
        </a>
    </div>
</form>
<?php
