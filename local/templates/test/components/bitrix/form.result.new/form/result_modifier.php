<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
//-----добавить id и класс тегу

$arResult['FORM_HEADER'] = str_replace('<form', '<form class="form" novalidate="novalidate"', $arResult['FORM_HEADER']);
$arResult['SUBMIT_BUTTON'] = str_replace('<input', '<input class="form__submit btn-invert btn-large"', $arResult['SUBMIT_BUTTON']);

if (!function_exists('customInputs')) {
  function customInputs($sid, $question, $arQuestions = [])
  {
    $id = $question['STRUCTURE'][0]['ID'];
    $fieldId = $question['STRUCTURE'][0]['FIELD_ID'];
    $type = $question['STRUCTURE'][0]['FIELD_TYPE'];
    $name = "form_{$type}_{$id}";
    $value = $question['STRUCTURE'][0]['VALUE'] ?? '';
    $placeholder = $arQuestions[$sid]['COMMENTS'] ?? '';
    $required = $question['REQUIRED'] === 'Y' ? 'required' : '';

    $gridParams = explode(' ', $question['STRUCTURE'][0]['FIELD_PARAM']);
    $phoneClass = ' ' . (in_array('phone-mask', $gridParams) ? 'phone-mask' : '');

    switch ($sid) {
      case 'SELECT':
        $name = "form_{$type}_{$sid}"; // change $id to $sid
        $selectPlaceholder = $question['STRUCTURE'][0]['MESSAGE'];
        $input = "
          <select id=\"form_{$sid}_{$fieldId}\" class=\"form__select\" name=\"{$name}\" {$required} data-placeholder=\"{$selectPlaceholder}\">
            <option value=\"\">Выберите пункт</option>
        ";
        foreach ($question['STRUCTURE'] as $value) {
          $input .= "<option value=\"{$value['ID']}\">{$value['MESSAGE']}</option>";
        }
        $input .= "</select>";
        break;
      case 'TEXTAREA':
        $input = "<textarea id=\"form_{$sid}_{$fieldId}\" class=\"form__textarea\" name=\"{$name}\" placeholder=\"{$placeholder}\" {$required}>{$value}</textarea>";
        break;
      default:
        $input = "<input id=\"form_{$sid}_{$fieldId}\" class=\"form__input{$phoneClass}\" type=\"{$type}\" name=\"{$name}\" value=\"{$value}\" placeholder=\"{$placeholder}\" {$required}>";
        break;
    }

    return $input;
  }
}
