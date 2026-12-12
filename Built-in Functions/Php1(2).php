<?php
$languages = ["PHP", "JavaScript", "Python", "Java"];
echo "Количество до удаления: " . count($languages) . PHP_EOL;
unset($languages[1]);
echo "Количество после удаления: " . count($languages) . PHP_EOL;
foreach ($languages as $key => $language) {
    echo $key . " — " . $language . PHP_EOL;
}
