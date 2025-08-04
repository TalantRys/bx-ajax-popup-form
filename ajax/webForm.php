<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: application/json; charset=UTF-8');
// Подключаем модуль веб-форм
CModule::IncludeModule("form");

// Проверка валидности отправки формы
if (check_bitrix_sessid()) {
  $formErrors = CForm::Check($_POST['WEB_FORM_ID'], $_REQUEST, false, "Y", 'Y');

  // Если не все обязательные поля заполнены
  if (count($formErrors)) {
    echo json_encode(['success' => false, 'errors' => $formErrors], JSON_UNESCAPED_UNICODE);
    exit;
  } elseif ($RESULT_ID = (new CFormResult)->Add($_POST['WEB_FORM_ID'], $_REQUEST)) {

    // Отправляем все события как в компоненте веб форм
    CFormCRM::onResultAdded($_POST['WEB_FORM_ID'], $RESULT_ID);
    (new CFormResult)->SetEvent($RESULT_ID);
    (new CFormResult)->Mail($RESULT_ID);

    // говорим что успешно заявку получили
    echo json_encode(['success' => true, 'errors' => []], JSON_UNESCAPED_UNICODE);
    exit;
  } else {
    // Какие-то еще ошибки произошли
    echo json_encode(['success' => false, 'errors' => $GLOBALS["strError"]], JSON_UNESCAPED_UNICODE);
    exit;
  }
} else {
  // Предотвратили CSRF атаку
  echo json_encode(['success' => false, 'errors' => ['sessid' => 'Не верная сессия. Попробуйте обновить страницу']], JSON_UNESCAPED_UNICODE);
  exit;
}

// Файл ниже подключать обязательно, там закрытие соединения с базой данных
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';