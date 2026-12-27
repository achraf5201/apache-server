<?php
    function fibonacci($a) {
        if ($a <= 1) 
            return $a;
        return fibonacci($a - 1) + fibonacci($a - 2);
    }
    function fibonacci_gen() {
        $a = 0;
        $b = 1;
        while (1) {
            yield $a;
            [$a, $b] = [$b, $a + $b];
        }
    }
    $i = 0;
    foreach (fibonacci_gen() as $num){
        if ($i >= 30)
            break;
        echo $num . " ";
        $i++;
    }

?>



