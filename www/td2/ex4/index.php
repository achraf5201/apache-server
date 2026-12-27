<?php
    function fact(int $n): int {
        try {
            if ($n < 0){
                throw new Exception("nombres négatifs.");
            }
        }
        catch (Exception $e){
            echo $e->getMessage() . "<br>";
            exit;
        }
        $val = 1;

        while ($n > 1) {
            $val *= $n;
            $n -= 1;
        }
            
        return $val;
    }

    function comb(int $k, int $n): float {
        return fact($n) / (fact($k) * fact($n - $k));
    }

    echo comb(5, 9);
?>