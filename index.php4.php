<?php
$first = trim(fgets(STDIN));
$last = trim(fgets(STDIN));
$patr = trim(fgets(STDIN));

$first = mb_convert_case($first, MB_CASE_TITLE, 'UTF-8');
$last = mb_convert_case($last, MB_CASE_TITLE, 'UTF-8');
$patr = mb_convert_case($patr, MB_CASE_TITLE, 'UTF-8');

$fullName = $last . ' ' . $first . ' ' . $patr;

$initials = mb_substr($first, 0, 1) . '.' . mb_substr($patr, 0, 1) . '.';
$surnameAndInitials = $last . ' ' . $initials;

$fio = mb_substr($last, 0, 1) . mb_substr($first, 0, 1) . mb_substr($patr, 0, 1);

echo "Полное имя: '$fullName'\n";
echo "Фамилия и инициалы: '$surnameAndInitials'\n";
echo "Аббревиатура: '$fio'\n";
