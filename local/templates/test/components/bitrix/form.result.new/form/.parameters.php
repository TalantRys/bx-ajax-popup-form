<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
Loc::loadLanguageFile(__FILE__);

if (!Loader::includeModule('iblock')) {
	return;
}

$arTemplateParameters = [
	"SUCCESS_MESSAGE" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SUCCESS_MESSAGE'),
		"TYPE" => "STRING",
		"SORT" => "20",		
	)
];
