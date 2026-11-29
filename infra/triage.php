<?php
    function triage_spo2($val)
    {
        $condition = "red";
        if ($val >= 95) {
            $condition = "green";
        }
        if ($val >= 90 && $val <= 94) {
            $condition = "yellow";
        }
        if ($val < 90) {
            $condition = "red";
        }
        if ($val == 0) {
            $condition = "black";
        }
        return $condition;
    }

    function triage_nadi($val)
    {
        $condition = "red";
        if ($val >= 60 && $val <= 100) {
            $condition = "green";
        }
        if (($val >= 50 && $val <= 59) || ($val >= 101 && $val <= 120)) {
            $condition = "yellow";
        }
        if ($val < 50 || $val > 120) {
            $condition = "red";
        }
        if ($val == 0) {
            $condition = "black";
        }
        return $condition;
    }

    function triage_suhu($val)
    {
        $condition = "red";
        if ($val >= 36 && $val <= 37.5) {
            $condition = "green";
        }
        if (($val >= 35 && $val <= 35.9) || ($val >= 37.6 && $val <= 38.5)) {
            $condition = "yellow";
        }
        if ($val < 35 || $val > 38.5) {
            $condition = "red";
        }
        if ($val == 0) {
            $condition = "black";
        }
        return $condition;
    }

    function triage_sistolik($val)
    {
        $condition = "red";
        if ($val >= 90 && $val <= 129) {
            $condition = "green";
        }
        if (($val >= 80 && $val <= 89) || ($val >= 130 && $val <= 159)) {
            $condition = "yellow";
        }
        if ($val < 80 || $val >= 160) {
            $condition = "red";
        }
        if ($val == 0) {
            $condition = "black";
        }
        return $condition;
    }

    function triage_napas($val)
    {
        $condition = "red";
        if ($val >= 12 && $val <= 20) {
            $condition = "green";
        }
        if (($val >= 10 && $val <= 11) || ($val >= 21 && $val <= 24)) {
            $condition = "yellow";
        }
        if ($val < 10 || $val > 24) {
            $condition = "red";
        }
        if ($val == 0) {
            $condition = "black";
        }
        return $condition;
    }

    function triage_from_vitals($spo2, $nadi, $suhu, $sistolik, $napas)
    {
        $hasil = [
            triage_spo2($spo2),
            triage_nadi($nadi),
            triage_suhu($suhu),
            triage_sistolik($sistolik),
            triage_napas($napas),
        ];

        if (triage_spo2($spo2) === "black" && triage_nadi($nadi) === "black" && triage_sistolik($sistolik) === "black" && triage_napas($napas) === "black") {
            return "Black";
        }

        if (in_array("red", $hasil, true)) {
            return "Red";
        }

        if (in_array("yellow", $hasil, true)) {
            return "Yellow";
        }

        return "Green";
    }
?>