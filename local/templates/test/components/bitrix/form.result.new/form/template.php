<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Web\Json;
$successMessage = $arParams['SUCCESS_MESSAGE'] ?? 'Ваш запрос успешно отправлен и будет рассмотрен в ближайшее время';
?>

<?= $arResult["FORM_HEADER"] // <form> 
?>
<!-- <div class="form__wrapper"> -->
<? if ($arResult["isFormNote"] === "Y"): ?>
  <p><?= $successMessage ?></p>
<? else: ?>
  <div class="form__top">
    <? if ($arResult["isFormTitle"] == "Y" && !empty($arResult['FORM_TITLE'])) { ?>
      <span class="form__title"><?= $arResult['FORM_TITLE'] ?></span>
    <? } ?>
    <? if (!empty($arResult["FORM_IMAGE"]) || !empty($arResult['FORM_DESCRIPTION'])) { ?>
      <div class="form__description">
        <? if (!empty($arResult["FORM_IMAGE"])) { ?>
          <img class="form__description-img" src="<?= $arResult["FORM_IMAGE"]["URL"] ?>" alt="form-manager.png">
        <? } ?>
        <? if (!empty($arResult['FORM_DESCRIPTION'])) { ?>
          <span class="form__description-text"><?= $arResult['FORM_DESCRIPTION'] ?></span>
        <? } ?>
      </div>
    <? } ?>
    <?/* if ($arResult["isFormImage"] == "Y" && !empty($arResult['FORM_IMAGE'])) { ?>
        <img src="<?= $arResult["FORM_IMAGE"]["URL"] ?>">
      <? } */ ?>
    <? if ($arResult["isFormErrors"] === "Y"): ?>
      <p class="errors form__error-msg">
        <?= $arResult["FORM_ERRORS_TEXT"] ?>
      </p>
    <? endif; ?>
  </div>
  <div class="form__inputs">
    <? foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
      if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
        echo customInputs($FIELD_SID, $arQuestion);
      } else {
        $fieldId = $arQuestion['STRUCTURE'][0]['FIELD_ID'];
        $gridParams = explode(' ', $arQuestion['STRUCTURE'][0]['FIELD_PARAM']);
        $class = '';
        foreach ($gridParams as $param) {
          if ($param == 'long' || $param == 'small') {
            $class = 'form__item_' . $param;
          }
        }
    ?>
        <div class="form__item <?= $class ?>">
          <label for="form_<?= $FIELD_SID ?>_<?= $fieldId ?>" class="form__label">
            <?= $arQuestion["CAPTION"];
            if ($arQuestion["REQUIRED"] == "Y") { ?>
              <span class="form__label-required-star">*</span>
            <? } ?>
          </label>
          <?= customInputs($FIELD_SID, $arQuestion, $arResult['arQuestions']) ?>
        </div>
    <?
      }
    } ?>
  </div>
  <div class="form__bottom">
    <div class="form__politic">
      Нажимая на кнопку "Отправить" вы соглашаетесь
      с <a href="javascript:void(0);" class="bold-blue form__politic-privacy privacy">Политикой конфиденциальности</a>
    </div>
    <?= $arResult['SUBMIT_BUTTON'] ?>

  </div>

<? endif; ?>
<!-- </div> -->
<?= $arResult["FORM_FOOTER"]; // </form> 

$settings = [
  'formName' => $arResult["arForm"]['SID'],
  'ajaxFile' => '/ajax/webForm.php',
  'successMessage' => $successMessage,
];
?>

<script>
  new window.Form(<?= Json::encode($settings); ?>);
</script>