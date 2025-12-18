<?php
$example_persons_array = [
    [
        'fullname' => 'Иванов Иван Иванович',
        'job' => 'tester',
    ],
    [
        'fullname' => 'Степанова Наталья Степановна',
        'job' => 'frontend-developer',
    ],
    [
        'fullname' => 'Пащенко Владимир Александрович',
        'job' => 'analyst',
    ],
    [
        'fullname' => 'Громов Александр Иванович',
        'job' => 'fullstack-developer',
    ],
    [
        'fullname' => 'Славин Семён Сергеевич',
        'job' => 'analyst',
    ],
    [
        'fullname' => 'Цой Владимир Антонович',
        'job' => 'frontend-developer',
    ],
    [
        'fullname' => 'Быстрая Юлия Сергеевна',
        'job' => 'PR-manager',
    ],
    [
        'fullname' => 'Шматко Антонина Сергеевна',
        'job' => 'HR-manager',
    ],
    [
        'fullname' => 'аль-Хорезми Мухаммад ибн-Муса',
        'job' => 'analyst',
    ],
    [
        'fullname' => 'Бардо Жаклин Фёдоровна',
        'job' => 'android-developer',
    ],
    [
        'fullname' => 'Шварцнегер Арнольд Густавович',
        'job' => 'babysitter',
    ],
];

function getFullnameFromParts($surname, $name, $patronomyc)
        {
            $fullname = $surname . ' ' . $name . ' ' . $patronomyc;
            return $fullname;
        };    


        $fullname = $example_persons_array[9]['fullname'];

        function getPartsFromFullname($fullname)
        {
            $resfull = explode(' ', $fullname);

            return [
                'surname' => $resfull[0],
                'name' => $resfull[1],
                'patronomyc' => $resfull[2]
            ];
        }


        function getShortName($fullname)
        {
            $respart = getPartsFromFullname($fullname);
            $shortname = $respart['name'] . ' ' . mb_substr($respart['surname'], 0, 1) . '.';
            return $shortname;
        }

        function getGenderFromName($fullname)
        {
            $respart = getPartsFromFullname($fullname);
            $sum = 0;
            if (mb_substr($respart['patronomyc'], -2, 2) === 'ич') {
                $sum += 1;
            } elseif (mb_substr($respart['patronomyc'], -3, 3) === 'вна') {
                $sum -= 1;
            } elseif ((mb_substr($respart['name'], -1, 1) === 'й') || (mb_substr($respart['name'], -1, 1) === 'н')) {
                $sum += 1;
            } elseif (mb_substr($respart['name'], -1, 1) === 'а') {
                $sum -= 1;
            } elseif (mb_substr($respart['surname'], -1, 1) === 'в') {
                $sum += 1;
            } elseif (mb_substr($respart['surname'], -2, 2) === 'ва') {
                $sum -= 1;
            } else {
                    $sum = 0;
                }
            
            if ($sum > 0) {
                return 1;
            } elseif ($sum < 0) {
                    return -1;
                } else {
                    return 0;
                }
        }

        function getGenderDescription($persons_array)
        {
            $men = array_filter($persons_array, function ($persons_array) {
                return (getGenderFromName($persons_array['fullname']) == 1);
            });

            $women = array_filter($persons_array, function ($persons_array) {
                return (getGenderFromName($persons_array['fullname']) == -1);
            });

            $undefinded = array_filter($persons_array, function ($persons_array) {
                return (getGenderFromName($persons_array['fullname']) == 0);
            });

            $number = count($men) + count($women) + count($undefinded);
            $menNumber = round(count($men) / $number * 100, 2);
            $womenNumber = round(count($women) / $number * 100, 2);
            $undefindedNumber = round(count($undefinded) / $number * 100, 2);

            echo <<<HEREDOCLETTER
            Гендерный состав аудитории:<br>
            ---------------------------<br>
            Мужчины - $menNumber%<br>
            Женщины - $womenNumber%<br>
            Не удалось определить - $undefindedNumber%<br>
            HEREDOCLETTER;
        }


        function getPerfectPartner($surname, $name, $patronomyc, $persons_array)
        {

            $surnameConverted = mb_convert_case($surname, MB_CASE_TITLE_SIMPLE);
            $nameConverted = mb_convert_case($name, MB_CASE_TITLE_SIMPLE);
            $patronomycConverted = mb_convert_case($patronomyc, MB_CASE_TITLE_SIMPLE);

            $fullname = getFullnameFromParts($surnameConverted, $nameConverted, $patronomycConverted);
            $gender = getGenderFromName($fullname);

            $randNum = rand(0, count($persons_array)-1);

            $randomPerson = $persons_array[$randNum]['fullname'];
            $randomGender = getGenderFromName($randomPerson);

            if ($gender != 0){
               
                while ($gender === $randomGender || $randomGender === 0) {
                    $randNum = rand(0, count($persons_array)-1);
                    $randomPerson = $persons_array[$randNum]['fullname'];
                    $randomGender = getGenderFromName($randomPerson);
                };

                $firstPerson = getShortName($fullname);
                $secondPerson = getShortName($randomPerson);
                $percent = mt_rand(5000, 10000) / 100;

                echo <<<HEREDOCLETTER
                $firstPerson + $secondPerson =
                ♡ Идеально на $percent% ♡
                HEREDOCLETTER;
            } else
                echo "Не сможем подобрать пару"; 
        
        }
