<?php get_header()?>
	<main class="main">
		<div class="search_notfound">
			<div class="search_notfound__title">
				Страница не найдена
			</div>
			<div class="search_notfound__text">
				Возможно, вы ввели неверный адрес.Попробуйте воспользоваться поиском или перейдите на главную страницу
			</div>
			<div class="search_notfound__btn">
				<a href="<?=home_url()?>">Вернуться на главную</a>
			</div>
		</div>
	</main>
    <style>
        .search_notfound {
            width: 600px;
            margin: 0 auto;
            min-height: 70vh;
            padding-top: 187px;
        }
        .search_notfound__img > svg {
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }
        .search_notfound__title {
            color: #4686D0;
            text-align: center;
            font-size: 26px;
            font-style: normal;
            font-weight: 600;
            line-height: 26px; /* 65% */
        }
        .search_notfound__text {
            color: #414141;
            text-align: center;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 26px; /* 162.5% */ 
            margin-top: 25px;
            margin-bottom: 39px;
        }
        .search_notfound__btn {
            color: #4584CC;
            text-align: center;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 100px;
            padding: 16px 0;
            display: block;
            width: 250px;
            margin: 0 auto;
            max-height: 50px;
            background: #F2F8FF; 
        }
        .search_notfound__btn > a {
            display: block;
            height: 100%;
            width: 100%;
        }
        @media (max-width: 585px) {
            .search_notfound {
                width: 100%;
                min-height: 85vh;
                padding-top: 179px;
            }
        }
    </style>
<?php get_footer()?>