




<? $APPLICATION->SetAdditionalCss("/node_modules/@fancyapps/fancybox/dist/jquery.fancybox.min.css"); ?>
<? $APPLICATION->SetAdditionalCss("/node_modules/choices.js/public/assets/styles/choices.min.css"); ?>


<? $APPLICATION->SetAdditionalCss(SITE_TEMPLATE_PATH . "/css/index.min.css"); ?>



<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/main.js'); ?>
<? $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/Form.js'); ?>
<? $APPLICATION->AddHeadScript('https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js'); ?>
<? $APPLICATION->AddHeadScript('/node_modules/@pivsemdmi/phone-mask-js/phone-mask.js'); ?>
<? $APPLICATION->AddHeadScript('/node_modules/just-validate/dist/just-validate.production.min.js'); ?>
<? $APPLICATION->AddHeadScript("/node_modules/choices.js/public/assets/scripts/choices.min.js"); ?>
<? $APPLICATION->AddHeadScript('/node_modules/@fancyapps/fancybox/dist/jquery.fancybox.min.js'); ?>



<!-- Show popup form by ajax with Fancybox 3 -->
<button class="header__btn btn-normal" type="button" data-fancybox-ajax data-type="ajax" data-src="/ajax/loadForm.php?webForm=1">
  Оставить заявку
</button>
<button class="header__btn btn-invert" type="button" data-fancybox-ajax data-type="ajax" data-src="/ajax/loadForm.php?webForm=2">
  Задать вопрос
</button>