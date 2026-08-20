<?php

// src/Twig/AppExtension.php

namespace App\Twig;

use App\Service\CalendarService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension {

    private $calendarService;

    public function __construct(CalendarService $calendarService) {
        $this->calendarService = $calendarService;
    }

    public function getFunctions(): array {
        return [
            new TwigFunction('render_calendar', [$this, 'renderCalendar'], ['is_safe' => ['html']]),
            new TwigFunction('number_format', [$this, 'formatNumber']),
            new TwigFunction('render_boat_calendar', [$this, 'renderBoatCalendar'], ['is_safe' => ['html']]),
            new TwigFunction('dataTable', [$this, 'renderDataTable'], ['is_safe' => ['html']]),
        ];
    }

    public function renderCalendar(int $year = 0, int $month = 0, int $licenceType = \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE, $forceDate = false): string {
        if ($year == 0) {
            $year = intval(date('Y'));
        }
        if ($month == 0) {
            $month = intval(date('m'));
        }
        return $this->calendarService->generateCalendar($year, $month, $licenceType, $forceDate);
    }

    public function renderBoatCalendar(int $boatId, int $year = 0, int $month = 0, $forceDate = false): string {
        if ($year == 0) {
            $year = intval(date('Y'));
        }
        if ($month == 0) {
            $month = intval(date('m'));
        }
        return $this->calendarService->generateBoatCalendar($boatId, $year, $month, $forceDate);
    }

    public function getFilters() {
        return [
            new TwigFilter('format_number', [$this, 'formatNumber']),
        ];
    }

    public function formatNumber($number) {
        return number_format($number, 0, '', ' ');
    }

    public function renderDataTable($selector, $order = ''): string {
        return '<script>new DataTable(\'' . $selector . '\', {
            ' . $order . '
    language: {
        info: \'Zobrazuji stranu _PAGE_ z celkových _PAGES_\',
        infoEmpty: \'Žádný záznam\',
        infoFiltered: \'(filtrováno z _MAX_ celkových záznamů)\',
        lengthMenu: \'Zobrazit _MENU_ záznamů na stránku\',
        zeroRecords: \'Nic nenalezeno\'
    }
    });</script>';
    }
}
