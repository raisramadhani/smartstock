<?php

if (!function_exists('generate_initials')) {
    /**
     * Generate a string of initials from a full name.
     *
     * @param string $name The full name
     *
     * @return string A string of 3-character initials, one for each word in the name
     */
    function generate_initials(?string $name): string
    {
        if (!$name) {
            return '';
        }

        return strtoupper(
            collect(explode(' ', $name))
                ->map(fn($w) => substr($w, 0, 3))
                ->join('')
        );
    }
}

if (!function_exists('generate_barcode')) {
    /**
     * Generate a barcode image from a given text.
     *
     * The generated image is a PNG image which contains the barcode and the original text.
     *
     * @param string $text The text to generate the barcode from
     * @param string|null $displayedText The text to display on the image
     *
     * @return string The generated image as a PNG data URI
     */
    function generate_barcode(string $text, ?string $displayedText = null)
    {
        $displayedText = $displayedText ?? $text;

        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($text, $generator::TYPE_CODE_128_A, 2, 50);
        $barcodeImage = imagecreatefromstring($barcode);

        $barcodeWidth = imagesx($barcodeImage);
        $barcodeHeight = imagesy($barcodeImage);

        $fontPath = storage_path('fonts/OpenSans_Condensed-Medium.ttf');
        $fontSize = 11;

        $textBox = imagettfbbox($fontSize, 0, $fontPath, $displayedText);
        $textWidth = abs($textBox[2] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);

        $padding = 5;
        $totalWidth = max($barcodeWidth, $textWidth) + ($padding * 2);
        $totalHeight = $barcodeHeight + $textHeight + ($padding * 3);

        $finalImage = imagecreatetruecolor($totalWidth, $totalHeight);
        $white = imagecolorallocate($finalImage, 255, 255, 255);
        $black = imagecolorallocate($finalImage, 0, 0, 0);
        imagefill($finalImage, 0, 0, $white);
        imageantialias($finalImage, true);

        imagecopy(
            $finalImage,
            $barcodeImage,
            ($totalWidth - $barcodeWidth) / 2,
            $padding,
            0,
            0,
            $barcodeWidth,
            $barcodeHeight
        );

        $marginTextTop = 3;
        $xText = ($totalWidth - $textWidth) / 2;
        $yText = $barcodeHeight + $padding + $marginTextTop + $textHeight;

        imagettftext(
            $finalImage,
            $fontSize,
            0,
            $xText,
            $yText,
            $black,
            $fontPath,
            $displayedText
        );

        $stream = fopen('php://memory', 'r+');
        imagepng($finalImage, $stream);
        rewind($stream);
        $imageData = stream_get_contents($stream);
        fclose($stream);

        imagedestroy($barcodeImage);
        imagedestroy($finalImage);

        return $imageData;
    }
}
