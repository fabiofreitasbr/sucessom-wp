    <footer class="bg-coolGray-900 py-10 relative ">
        <div class="container mx-auto px-4  text-white ">
            <div class="grid grid-cols-1  lg:gap-y-4  place-items-center">
                <div class="flex flex-col md:col-span-1  gap-y-6 md:gap-y-10 justify-center items-center lg:justify-start lg:items-start">
                    <img src="<?php echo get_bloginfo('template_url'); ?>/img/logo.png" alt="" class="" />
                </div>
                <div class="my-3">
                    <p class=" text-center text-xs font-semibold ">
                        Copyright © 2025 - Sucessom <br />
                        Todos os direitos reservados.
                    </p>
                </div>
                <div class="my-3 col-span-1">
                    <div>
                        <?php
                        // Lista de redes sociais
                        $redesLista = [
                            [
                                "title" => "Facebook",
                                "icon" => "fab fa-facebook-square",
                                "link" => InfoVar::show('facebook')
                            ],
                            [
                                "title" => "Instagram",
                                "icon" => "fab fa-instagram",
                                "link" => InfoVar::show('instagram')
                            ],
                            [
                                "title" => "LinkedIn",
                                "icon" => "fab fa-linkedin",
                                "link" => InfoVar::show('linkedin')
                            ]
                        ];

                        // Classes de estilo (pode vir de props ou ser fixo)
                        $classColor = "text-gray-700";
                        $classHoverColor = "hover:text-blue-500";
                        ?>

                        <div class="<?php echo $classColor; ?> flex space-x-6 justify-center items-center lg:justify-start">
                            <?php foreach ($redesLista as $rede): ?>
                                <div>
                                    <a href="<?php echo esc_url($rede['link']); ?>" target="_blank" aria-label="<?php echo esc_attr($rede['title']); ?>">
                                        <i class="<?php echo $rede['icon']; ?> w-6 h-6 md:w-6 md:h-6 <?php echo $classHoverColor; ?>"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
                <div class="my-3 col-span-1">
                    <a href="<?php echo InfoVar::show('whatsapp'); ?>" target="_blank">
                        <button class="bg-lime-300 flex flex-row gap-2  place-items-center rounded-md  py-2 px-8 md:py-2 md:px-12   text-black text-base md:text-lg uppercase font-light">
                            <i class="fas fa-headphones md:h-6 md:w-6"></i>
                            ENTRE EM CONTATO
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?php echo get_bloginfo('template_url'); ?>/js/script.js?v=1.0.4"></script>
    <?php echo wp_footer() ?>
    </body>
</html>