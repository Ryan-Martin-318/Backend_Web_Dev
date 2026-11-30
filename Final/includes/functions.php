<?php
    function printSafe(string$string) {
        echo htmlspecialchars($string);
    }