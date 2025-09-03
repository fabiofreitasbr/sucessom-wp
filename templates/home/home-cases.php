<div class="py-6 md:py-10 mx-0">
    <div class="mx-auto md:px-4 container">
        <div class="splide" id="splidelogos" role="group" aria-label="Splide Basic HTML Example">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php
                    $dadosCases = dadosCases();
                    foreach ($dadosCases as $singleCases) { ?>
                        <li class="splide__slide bg-trueGray-100 rounded-lg p-4 md:w-[10rem] md:h-[10rem] flex flex-cols-7 justify-center items-center">
                            <img alt="" loading="lazy" width="185" height="64" decoding="async" data-nimg="1" class="md:w-100 md:h-100" style="color:transparent" src="<?php echo get_bloginfo('template_url') . $singleCases['img']; ?>" />
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</div>