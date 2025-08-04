<?php
use Bitrix\Main\Web\Json;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

$context = \Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();
$form_id = htmlspecialcharsbx($request["webForm"]) ?? false;

?>
<div class="fancybox-content" style="max-width: 554px;">
<?  $APPLICATION->IncludeComponent(
    "bitrix:form.result.new",
    "form",
    array(
      "AJAX_MODE" => "N",
      "AJAX_OPTION_JUMP" => "N",
      "AJAX_OPTION_STYLE" => "Y",
      "AJAX_OPTION_HISTORY" => "N",
      "WEB_FORM_ID" => $form_id,
      "CACHE_TIME" => "3600",
      "CACHE_TYPE" => "A",
      "CHAIN_ITEM_LINK" => "",
      "CHAIN_ITEM_TEXT" => "",
      "EDIT_URL" => "",
      "IGNORE_CUSTOM_TEMPLATE" => "Y",
      "LIST_URL" => "",
      "SEF_MODE" => "N",
      "SUCCESS_URL" => "",
      "SUCCESS_MESSAGE" => "Ваш запрос успешно отправлен и будет рассмотрен в ближайшее время",
      "USE_EXTENDED_ERRORS" => "N",
      "COMPONENT_TEMPLATE" => "",
      "VARIABLE_ALIASES" => array(
        "WEB_FORM_ID" => "WEB_FORM_ID",
        "RESULT_ID" => "RESULT_ID",
      ),
    ),
  );
?>
</div>
<? require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';
