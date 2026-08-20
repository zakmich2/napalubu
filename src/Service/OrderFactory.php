<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Service;

use App\Entity\NaPalubuOrder;
use Defr\QRPlatba\QRPlatba;
use Twig\Environment;
use Mpdf\Mpdf;
use Symfony\Component\HttpKernel\KernelInterface;
use Knp\Snappy\Pdf;
use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Spatie\Browsershot\Browsershot;
use App\Service\AssetEncryptionService;

/**
 * Description of OrderFactory
 *
 * @author Dell
 */
class OrderFactory {

    private NaPalubuOrder $order;
    private QRPlatba $qr;
    private Environment $twig;
    private KernelInterface $kernel;
    private Pdf $SnapyPdf;
    private UrlGeneratorInterface $UrlGenerator;
    private AssetEncryptionService $assetServ;

    public const QRSize = 220;

    public function __construct(NaPalubuOrder $order, QRPlatba $qr, Environment $twig, KernelInterface $kernel, Pdf $pdf, UrlGeneratorInterface $urlGen, AssetEncryptionService $asrv) {
        $this->order = $order;
        $this->qr = $qr;
        $this->twig = $twig;
        $this->kernel = $kernel;
        $this->SnapyPdf = $pdf;
//        $this->SnapyPdf->setOption('allow', 'e:/Projekty/NaPalubu/NaPalubu/public');
//        $this->SnapyPdf->setOption('no-stop-slow-scripts', true);
        $this->UrlGenerator = $urlGen;
        $this->assetServ = $asrv;

        $this->SnapyPdf->setOption('print-media-type', true);
        $this->SnapyPdf->setOption('viewport-size', 'A3');
    }
    
    public function setOrder(NaPalubuOrder $order):void{
        $this->order = $order;
    }

    /**
     * Získá celkovou cenu objednávky včetně slevy a přidaných služeb.
     *
     * Tato metoda vypočítá celkovou cenu objednávky, která zahrnuje základní cenu termínu,
     * slevu (pokud je nastavena) a cenu za přidané služby. Pokud je sleva aplikována, 
     * cena termínu je upravena podle procentuální hodnoty slevy. Poté se k celkové ceně 
     * přičítají ceny za přidané služby (např. další služby během pobytu).
     *
     * @return float Celková cena objednávky včetně slevy a přidaných služeb.
     */
    public function getTotalPrizeIncludeDiscount(): float {
        $term = $this->order->getTerm();
        $percentDiscount = $this->getDiscount();

        $prizeSrvs = 0;
        foreach ($this->order->getAdditionalServices() as $srv) {
            $prizeSrvs += $srv->getTotalPrize($term->getTotalDays());
        }

        $prize = $term->getPrize();
        if ($percentDiscount > 0) {
            $prize = $prize * (1 - $percentDiscount / 100);
        }
        $prize = $prize + $prizeSrvs;
        return $prize;
    }

    public function getDiscount(): float {
        $term = $this->order->getTerm();
        if ($term->isLastOrFirstMinute()) {
            $percentDiscount = $term->getPercentDiscount();
        } else {
            $percentDiscount = $this->getUserDiscount();
        }
        return $percentDiscount;
    }

    public function getUserDiscount(): float {
        return $this->order->getRelation()->getUserDiscount()->getValue();
    }

    public function getDiscountName(): string {
        $term = $this->order->getTerm();
        if ($term->isLastOrFirstMinute()) {
            return $term->getFirstOrLastMinuteText();
        } else {
            return $this->order->getRelation()->getUserDiscount()->getName();
        }
    }

    /**
     * Získá hodnotu slevy v korunách na základě procentuální slevy.
     *
     * Tato metoda vypočítá a vrátí hodnotu slevy na základě procentuální slevy
     * a celkové ceny objednávky. Pokud je sleva vyšší než nula, je částka slevy 
     * vypočítána podle procenta a ceny objednávky.
     *
     * @return float Hodnota slevy v korunách. Pokud není sleva nastavena, vrací 0.
     */
    public function getDiscountInKc(): float {
        $term = $this->order->getTerm();
        $percentDiscount = $this->getDiscount();
        $prize = $term->getPrize();
        $discount = 0;
        if ($percentDiscount > 0) {
            $discount = $prize * ($percentDiscount / 100);
            $discount = round($discount);
        }
        return $discount;
    }

    /**
     * Generuje QR kód jako HTML img tag pro zálohovou fakturu.
     *
     * Tato metoda generuje QR kód na základě zadané částky (prize) a dalších údajů
     * souvisejících s platbou, jako jsou účet, IBAN a variabilní symbol. QR kód je 
     * následně vrácen jako HTML img tag, který lze použít v dokumentech.
     *
     * @param float $prize Částka (včetně daně), pro kterou se má QR kód generovat.
     *
     * @return string HTML tag pro zobrazení QR kódu jako obrázku.
     *
     * @throws InvalidArgumentException Pokud zadaná částka není platná.
     */
    public function getQRImageAsHTMLImg($prize): string {
        $this->setPaymentQR($prize);
        if (file_exists($this->getDepositQRPaymentFullName())) {
            unlink($this->getDepositQRPaymentFullName());
        }
        $this->qr->saveQRCodeImage($this->getDepositQRPaymentFullName(), 'png', self::QRSize);
        return $this->qr->getQRCodeImage(true, self::QRSize);
    }
    
    public function getRemainInvoiceQRAsURL(): string{
        $this->getRemainPayQR();
        return $this->assetServ->generateSecureUrl($this->getRemainQRPaymentFullName());
    }

    private function setPaymentQR($prize): void {
        $this->qr->setAccount('2401566792/2010')
                ->setIBAN('CZ2920100000002401566792')
                ->setVariableSymbol($this->order->getYearNumber() . $this->order->getNumber())
                ->setAmount($prize);
    }

    /**
     * Vygeneruje QR kód pro zálohovou fakturu a vrátí jej jako HTML `<img>` tag.
     *
     * Tato funkce vytvoří QR kód na základě částky odpovídající polovině
     * celkové ceny po slevě a vrátí jej jako HTML `<img>` tag.
     *
     * @return string HTML kód obrázku s QR kódem.
     */
    public function getDepositInvoiceQR(): string {
        if ($this->order->GetDepositInvoicePercentage() == 50) {
            $prize = $this->getTotalPrizeIncludeDiscount() / 2;
        } else {
            $prize = $this->getTotalPrizeIncludeDiscount();
        }
        return $this->getQRImageAsHTMLImg($prize);
    }
    
    public function getRemainPayQR(): string{
        $this->setPaymentQR($this->order->RemainsPay());
        if (file_exists($this->getRemainQRPaymentFullName())) {
            unlink($this->getRemainQRPaymentFullName());
        }
        $this->qr->saveQRCodeImage($this->getRemainQRPaymentFullName(), 'png', self::QRSize);
        return $this->getQRImageAsHTMLImg($this->order->RemainsPay());
    }

    public function getDepositInvoiceQRAsURL(): string {
        $this->getDepositInvoiceQR();
        return $this->assetServ->generateSecureUrl($this->getDepositQRPaymentFullName());
    }

    /**
     * Vygeneruje QR kód pro celkovou fakturovanou částku a vrátí jej jako HTML `<img>` tag.
     *
     * Tato funkce vytvoří QR kód na základě celkové ceny po slevě
     * a vrátí jej jako HTML `<img>` tag.
     *
     * @return string HTML kód obrázku s QR kódem.
     */
    public function getInvoiceQR(): string {
        return $this->getQRImageAsHTMLImg($this->getTotalPrizeIncludeDiscount());
    }

    /**
     * Vygeneruje QR kód pro doplňkovou platbu a vrátí jej jako HTML `<img>` tag.
     *
     * Tato funkce vytvoří QR kód na základě zbývající částky k úhradě
     * objednávky a vrátí jej jako HTML `<img>` tag.
     *
     * @return string HTML kód obrázku s QR kódem.
     */
    public function getAdditionalPaymentInvoiceQR(): string {
        return $this->getQRImageAsHTMLImg($this->order->RemainsPay());
    }

    /**
     * Vygeneruje QR kód na základě zvoleného typu platby.
     *
     * Podle hodnoty parametru `$type` vrátí odpovídající QR kód jako HTML `<img>` tag:
     * - `1` → Zálohová faktura (`getDepositInvoiceQR()`)
     * - `2` → Celková faktura (`getInvoiceQR()`)
     * - `3` → Doplatková faktura (`getAdditionalPaymentInvoiceQR()`)
     * - Ostatní hodnoty → Výchozí je celková faktura (`getInvoiceQR()`)
     *
     * @param int $type Typ platby (1 = záloha, 2 = celková částka, 3 = doplatek).
     * @return string HTML kód obrázku s QR kódem.
     */
    public function getQRByType($type): string {
        switch ($type) {
            case 1:
                return $this->getDepositInvoiceQR();
            case 2:
                return $this->getInvoiceQR();
            case 3:
                return $this->getAdditionalPaymentInvoiceQR();
            default:
                return $this->getInvoiceQR();
        }
    }

    /**
     * Získá obsah zálohové faktury jako řetězec.
     *
     * Tato metoda vrátí obsah zálohové faktury ve formátu PDF jako řetězec. 
     * Pokud již existuje uložený soubor zálohové faktury, přečte a vrátí jeho obsah.
     * Pokud faktura neexistuje, vygeneruje ji pomocí šablony, uloží ji jako PDF 
     * a vrátí její obsah jako řetězec.
     *
     * - Faktura je generována pomocí šablony `documents/invoice_deposit.html.twig`.
     * - PDF je generováno pomocí knihovny mPDF.
     * - Do faktury je přidán QR kód generovaný metodou `getQRImageAsHTMLImg`.
     *
     * @return string Obsah zálohové faktury ve formě PDF jako řetězce.
     *
     * @throws RuntimeException Pokud nelze vytvořit nebo uložit fakturu.
     */
    public function getDepositInvoice(): string {
        if ($this->existDepositInvoice()) {
            unlink($this->getDepositInvoiceFullName());
        }

        $this->SnapyPdf->generate($this->UrlGenerator->generate('invoice_html', ['id' => $this->order->getId(), 'type' => 1], UrlGeneratorInterface::ABSOLUTE_URL), $this->getDepositInvoiceFullName());

        return file_get_contents($this->getDepositInvoiceFullName());
    }

    public function getBoatTitulkaW100MaskName(): string {
        $projectDir = $this->kernel->getProjectDir();
        $mainPicture = $this->order->getBoat()->getMainImagePicture();
        $pi = pathinfo($mainPicture);
        return $pi['dirname'] . '/' . $pi['filename'] . 'w100Mask.png';
    }

    public function getBoatTitulkaW100Mask(): string {
        $fileName = $this->getBoatTitulkaW100MaskName();
        if (file_exists($fileName)) {
            return $fileName;
        } else {
            $this->createBoatTitulkaW100MaskImage();
            return $fileName;
        }
    }

    private function createBoatTitulkaW100MaskImage() {
        $projectDir = $this->kernel->getProjectDir();
        $imagePath = $projectDir . '/public/' . $this->order->getBoat()->getMainImagePicture();
        $maskPath = $projectDir . '/public/images/team/maskaMilnik_gradient.png';
        $outputPath = $this->getBoatTitulkaW100MaskName();

// Načti původní obrázek
        $image = imagecreatefromjpeg($imagePath);
        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

// Vypočítej novou velikost (šířka 100 px, zachování poměru)
        $newWidth = 340;
        $newHeight = intval($origHeight * ($newWidth / $origWidth));

// Zmenši obrázek
        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

// Načti masku
        $mask = imagecreatefrompng($maskPath);
        $resizedMask = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resizedMask, $mask, 0, 0, 0, 0, $newWidth, $newHeight, imagesx($mask), imagesy($mask));

// Výstupní obrázek s průhledností
        $output = imagecreatetruecolor($newWidth, $newHeight);
        imagesavealpha($output, true);
        imagealphablending($output, false);
        $transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
        imagefill($output, 0, 0, $transparent);

// Aplikuj masku pixel po pixelu
        for ($y = 0;
                $y < $newHeight;
                $y++) {
            for ($x = 0;
                    $x < $newWidth;
                    $x++) {
                $rgb = imagecolorat($resizedImage, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                $gray = imagecolorat($resizedMask, $x, $y) & 0xFF;
                $alpha = 127 - floor($gray * 127 / 255); // černá = průhledná, bílá = neprůhledná

                $color = imagecolorallocatealpha($output, $r, $g, $b, $alpha);
                imagesetpixel($output, $x, $y, $color);
            }
        }

// Ulož výsledek
        imagepng($output, $outputPath);

// Úklid
        imagedestroy($image);
        imagedestroy($resizedImage);
        imagedestroy($mask);
        imagedestroy($resizedMask);
        imagedestroy($output);
    }

    public function getCSS($baseUrl = false, $cssFiles = false): string {
        $cssContentAll = '';
        if (!$cssFiles) {
            $cssFiles = [
                '/public/style/bootstrap/css/bootstrap.min.css',
                '/public/css/smlouva-o-pronajmu-motoroveho-plavidla.css',
                '/public/css/style.css',
                '/public/css/print.css'
            ];
        }
        $projectDir = $this->kernel->getProjectDir();
        foreach ($cssFiles as $cssFile) {
            $filePath = $projectDir . $cssFile;
            if (file_exists($filePath)) {
                $cssContent = file_get_contents($filePath);
                if ($cssContent) {
                    $cssContentAll .= $cssContent;
                } else {
                    error_log("CSS soubor {$filePath} je prázdný.");
                }
            } else {
                error_log("CSS soubor {$filePath} neexistuje.");
            }
        }
        if ($baseUrl) {
            $cssContentAll = preg_replace_callback(
                    '/url\((\'|")?(?!http|https|\/\/)([^\'")]+)(\'|")?\)/i',
                    function ($matches) use ($baseUrl) {
                        return 'url(' . $baseUrl . '/' . ltrim($matches[2], '/') . ')';
                    },
                    $cssContentAll
            );
        }
        return $cssContentAll;
    }

    /**
     * Získá obsah smlouvy jako řetězec.
     *
     * Tato metoda vrátí obsah smlouvy. Pokud již existuje soubor se smlouvou,
     * přečte a vrátí jeho obsah. Pokud smlouva neexistuje, vygeneruje ji
     * na základě šablony, uloží ji jako PDF a vrátí její obsah jako řetězec.
     *
     * - Smlouva se generuje pomocí šablony `documents/contract.html.twig`.
     * - PDF je generováno pomocí knihovny mPDF.
     *
     * @return string Obsah smlouvy ve formě PDF jako řetězce.
     *
     * @throws RuntimeException Pokud nelze vytvořit nebo uložit smlouvu.
     */
    public function getContract(): string {
        if ($this->existContract()) {
            return file_get_contents($this->getContractFullName());
        }


        $this->SnapyPdf->generate($this->UrlGenerator->generate('contract_html', ['id' => $this->order->getId()], UrlGeneratorInterface::ABSOLUTE_URL), $this->getContractFullName());
//$this->SnapyPdf->generate('http://novyweb.napalubu.eu/objednavka/smlouva/html/1', $this->getContractFullName());
        return file_get_contents($this->getContractFullName());
    }

    public function getVOPPdf(): string {
        if (file_exists($this->getVOPPdfName())) {
            unlink($this->getVOPPdfName());
        }
        $this->SnapyPdf->generate($this->UrlGenerator->generate('vop_render', [], UrlGeneratorInterface::ABSOLUTE_URL), $this->getVOPPdfName());
        return file_get_contents($this->getVOPPdfName());
    }

    /**
     * Získá pracovní adresář pro objednávku.
     *
     * Tato metoda sestaví a vrátí plnou cestu k adresáři objednávky na základě
     * čísla roku a čísla objednávky. Pokud adresář neexistuje, pokusí se jej vytvořit.
     *
     * Adresář je umístěn v `public/orders/{yearNumber}/{orderNumber}`.
     *
     * @return string Plná cesta k adresáři objednávky. Pokud se adresář nepodaří vytvořit, vrací prázdný řetězec.
     *
     * @throws RuntimeException Pokud dojde k chybě při pokusu vytvořit adresář.
     */
    public function getOrderDirectory(): string {
// Získání cesty k project directory
        $projectDir = $this->kernel->getProjectDir();

// Vytvoření úplné cesty
        $fullPath = $projectDir . '/public/orders/' . $this->order->getYearNumber() . '/' . $this->order->getNumber();

// Kontrola, zda adresář existuje
        if (is_dir($fullPath)) {
            return $fullPath; // Adresář existuje
        } else {
            if (mkdir($fullPath, 0777, true)) { // Adresář neexistuje
                return $fullPath;
            } else {
                return '';
            }
        }
    }

    /**
     * Získá název souboru zálohové faktury.
     *
     * Tato metoda generuje název souboru zálohové faktury ve formátu:
     * `depositInvoice{orderNumber}.pdf`, kde `{orderNumber}` je číslo objednávky.
     *
     * @return string Název souboru zálohové faktury (včetně přípony `.pdf`).
     *
     * @throws RuntimeException Pokud objekt `order` nebo jeho metoda `getOrderNumber`
     * nevrátí platnou hodnotu.
     */
    public function getDepositInvoiceName(): string {
        return 'depositInvoice' . $this->order->getOrderNumber() . '.pdf';
    }

    /**
     * Získá plný název souboru zálohové faktury.
     *
     * Tato metoda sestaví úplnou cestu k souboru zálohové faktury na základě
     * pracovního adresáře objednávky a názvu zálohové faktury.
     *
     * @return string Plná cesta k souboru zálohové faktury (včetně názvu a přípony).
     *
     * @throws RuntimeException Pokud metody `getOrderDirectory` nebo `getDepositInvoiceName`
     * nevrátí platné hodnoty.
     */
    private function getDepositInvoiceFullName(): string {
        return $this->getFullName($this->getDepositInvoiceName());
    }

    private function getDepositQRPaymentFullName(): string {
        return $this->getFullName('depositQR.png');
    }
    
    private function getRemainQRPaymentFullName(): string{
        return $this->getFullName('remainQR.png');
    }

    /**
     * Kontroluje, zda existuje zálohová faktura.
     *
     * Tato metoda ověřuje, zda existuje soubor zálohové faktury na základě jejího
     * plného názvu. Pokud soubor existuje, vrátí `true`, jinak vrátí `false`.
     *
     * @return bool Vrací `true`, pokud zálohová faktura existuje, jinak `false`.
     *
     * @throws RuntimeException Pokud není možné získat plný název zálohové faktury
     * (v závislosti na implementaci metody `getDepositInvoiceFullName`).
     */
    private function existDepositInvoice(): bool {
        if (file_exists($this->getDepositInvoiceFullName())) {
            return true;
        }
        return false;
    }

    /**
     * Získá název souboru smlouvy.
     *
     * Tato metoda generuje název souboru smlouvy ve formátu:
     * `contract{orderNumber}.pdf`, kde `{orderNumber}` je číslo objednávky.
     *
     * @return string Název souboru smlouvy (včetně přípony `.pdf`).
     *
     * @throws RuntimeException Pokud objekt `order` nebo jeho metoda `getOrderNumber` 
     * nevrátí platnou hodnotu.
     */
    public function getContractName(): string {
        return 'contract' . $this->order->getOrderNumber() . '.pdf';
    }

    /**
     * Získá plný název souboru smlouvy.
     *
     * Tato metoda sestaví úplnou cestu k souboru smlouvy na základě
     * pracovního adresáře objednávky a názvu smlouvy.
     *
     * @return string Plná cesta k souboru smlouvy (včetně názvu a přípony).
     *
     * @throws RuntimeException Pokud metody `getOrderDirectory` nebo `getContractName`
     * nevrátí platné hodnoty.
     */
    private function getContractFullName(): string {
        return $this->getFullName($this->getContractName());
    }

    private function getFullName($fileName): string {
        return $this->getOrderDirectory() . '/' . $fileName;
    }

    private function getVOPPdfName(): string {
        return $this->getFullName('vop.pdf');
    }

    /**
     * Kontroluje, zda existuje smlouva.
     *
     * Tato metoda ověřuje, zda existuje soubor smlouvy na základě jejího plného názvu.
     * Pokud soubor existuje, vrátí `true`, jinak vrátí `false`.
     *
     * @return bool Vrací `true`, pokud smlouva existuje, jinak `false`.
     *
     * @throws RuntimeException Pokud není možné získat plný název smlouvy
     * (v závislosti na implementaci metody `getContractFullName`).
     */
    private function existContract(): bool {
        if (file_exists($this->getContractFullName())) {
            return true;
        }
        return false;
    }

    /**
     * Vrací datum splatnosti objednávky.
     *
     * Datum splatnosti je vypočítáno jako jeden týden před začátkem období (`DateFrom`), 
     * které je přiřazeno k objednávce.
     *
     * @return \DateTimeInterface Vypočítané datum splatnosti, což je instance `DateTimeImmutable`.
     *
     * @throws \LogicException Pokud hodnota `DateFrom` není nastavena nebo je neplatná.
     */
    public function getDueDate(): \DateTimeInterface {
        $from = $this->order->getTerm()->getDateFrom();
        return $from->modify('-1 week');
    }

    public function getPayDeadLineByType(int $type): \DateTime {
        switch ($type) {
            case 1:
                $date = clone $this->order->getDateCreated();
                $date->modify('+3 days');
                return $date;
            case 2:
                $date = clone $this->order->getTerm()->getDateFrom();
                $date->modify('-14 days');
                return $date;
            case 3:
                $date = clone $this->order->getTerm()->getDateFrom();
                $date->modify('-7 days');
                return $date;
            default:
                return new \DateTime();
        }
    }

    /*
     * Vraci procento storna, podle toho, kdy je k aktualnimu data zadano storno.
     */

    public function getStornoAmount(): float {
        $startDate = $this->order->getTerm()->getDateFrom();
        $today = new \DateTime();
        $diffDays = $startDate->diff($today)->days;

        $stornoPercent = 0;
        if ($diffDays >= 60) {// pokud pocet dni do zacatku terminu je vetsi nebo roven 60
            $stornoPercent = 15;
        } elseif ($diffDays >= 14) {// pokud je pocet dni do zacatku terminu vetsi nebo roven 14
            $stornoPercent = 50;
        } else {
            $stornoPercent = 100;
        }
        return $stornoPercent;
    }
    
    /*
     * Vezme cenu objednavky a vypocte sumu storna, podle poctu dni co zbyva do zacatku terminu.
     */
    public function getStornoAmountInKc(): float{
        return round($this->order->getPrize() * $this->getStornoAmount() / 100);
    }
    
    /*
     * Vrati sumu, kterou dostane uzivatel zpet pri uplatneni storna.
     * Muze byt i minus.
     */
    public function getStornoRefundAmount(): float{
        return $this->order->PaidByNow() - $this->getStornoAmountInKc();
    }
}
