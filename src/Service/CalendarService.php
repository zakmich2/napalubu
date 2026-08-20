<?php

// src/Service/CalendarService.php

namespace App\Service;

use Symfony\Component\Asset\Packages;
use App\Repository\NaPalubuOrderTermRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CalendarService {

    private Packages $asset;
    private NaPalubuOrderTermRepository $otr;
    private UrlGeneratorInterface $urlGenerator;
    private SessionStorage $store;
    private \App\Repository\NaPalubuBoatRepository $br;

    public function __construct(Packages $assetsManager, NaPalubuOrderTermRepository $otr, UrlGeneratorInterface $urlGenerator, SessionStorage $store, \App\Repository\NaPalubuBoatRepository $br) {
        $this->asset = $assetsManager;
        $this->otr = $otr;
        $this->urlGenerator = $urlGenerator;
        $this->store = $store;
        $this->br = $br;
    }

    private function getWeekDays(): array {
        return ['PO', 'ÚT', 'ST', 'ČT', 'PÁ', 'SO', 'NE'];
    }

    private function getMonthNames(): array {
        return [1 => 'Leden', 2 => 'Únor', 3 => 'Březen', 4 => 'Duben', 5 => 'Květen', 6 => 'Červen', 7 => 'Červenec', 8 => 'Srpen', 9 => 'Září', 10 => 'Říjen', 11 => 'Listopad', 12 => 'Prosinec'];
    }

    public function generateBoatCalendar(int $boatId, int $year, int $month, $forceDate = false): string {
        $boat = $this->br->find($boatId);
        $term = $this->otr->getFirstFreeTermFromNow($boat->getLicenceTypeId(), $boat);
        if ($term) {
            $term = $term[0];
            if (!$forceDate) {
                $year = $term->getDateFrom()->format('Y');
                $month = $term->getDateFrom()->format('n');
            }
        }

        $calendar = '<div class="calendar-upper"><h4 class="h4-blue">Klikněte na datum a plujte!</h4>';
        $firstDayOfMonth = new \DateTime("$year-$month-01");
        $lastDayOfMonth = (clone $firstDayOfMonth)->modify('last day of this month');
        // Předešlý a následující měsíc
        $previousMonth = (clone $firstDayOfMonth)->modify('last day of previous month');
        $nextMonth = (clone $lastDayOfMonth)->modify('first day of next month');

        $calendar .= '</div>';

        $calendar .= '<div class="calendar-heading">
                            <i class="fa fa-arrow-left-long calendar-heading-left" onclick="LoadBoatCalendar(\'calendar\', ' . $boatId . ', ' . $previousMonth->format('Y') . ', ' . $previousMonth->format('n') . ', 1);"></i>
                            <i class="fa fa-arrow-right-long calendar-heading-right" onclick="LoadBoatCalendar(\'calendar\', ' . $boatId . ', ' . $nextMonth->format('Y') . ', ' . $nextMonth->format('n') . ', 1);"></i>
                            <h4 class="h4-blue text-center">' . $this->getMonthNames()[$month] . ' ' . $year . '</h4>
                        </div>';
        $calendar .= '<div class="calendar-row">';
        // Vytvořte hlavičku kalendáře s názvy dnů
        foreach ($this->getWeekDays() as $day) {
            $calendar .= '<div class="calendar-cell">' . $day . '</div>';
        }
        $calendar .= '</div>';

        $calendar .= '<div>';
        /* foreach ($this->getCalendarDaysByWeeks($month, $year) as $week) {
          $calendar .= '<div class="calendar-row">';
          foreach ($week as $day) {
          $dayObj = new \DateTime($day['date']);
          $calendar .= '<div class="calendar-cell ' . (($day['actualMonth']) ?: 'calendar-cell-disabled') . '">' . $dayObj->format('j') . '</div>';
          }
          $calendar .= '</div>';
          $startOfWeek = new \DateTime($week[0]['date']);
          $lastEndDayOfWeek = new \DateTime($week[6]['date']);
          $terms = $this->otr->findByBoatStartEndDayAndLicenceType($boatId, $startOfWeek, $lastEndDayOfWeek, true);
          //$calendar .= $this->renderWeekTerms($startOfWeek, $lastEndDayOfWeek, $terms, $boatId);
          } */
        $daysByWeeks = $this->getCalendarDaysByWeeks($month, $year);
        $startOfCallendar = new \DateTime($daysByWeeks[0][0]['date']);
        $endOfCallendar = new \DateTime($daysByWeeks[count($daysByWeeks) - 1][6]['date']);
        $monthTerms = $this->otr->findByBoatStartEndDayAndLicenceType($boatId, $startOfCallendar, $endOfCallendar, $boat->getLicenceTypeId(), true, true);
        $daysTerms = $this->prepareTermsForCalendar($monthTerms, $startOfCallendar, $endOfCallendar);
        $selectedclass = '';
        //$term = $this->getOrderSelectedTerm();
        //if (!$term) {
        //$term = $this->otr->findMostExpensiveFreeTermByMonthAndLicenceType($month, false, $boatId);

        foreach ($daysByWeeks as $week) {
            $calendar .= '<div class="calendar-row">';
            $weekHasTerm = false;
            foreach ($week as $day) {
                $dayObj = new \DateTime($day['date']);
                $dayFormatted = $dayObj->format('d.m.Y');
                $today = new \DateTime();
                $today->setTime(0, 0, 0);
                $dayObj->setTime(0, 0, 0);
                if (empty($daysTerms[$dayFormatted]) || $dayObj < $today) {
                    $class = ' noTermDay line-through';
                    $occupied = '';
                    $js = '';
                } else {
                    $class = ' freeTermDay';
                    $occupied = '';
                    $js = 'onclick="CalendarDayClick(this, ' . $boatId . ');"';
                    $weekHasTerm = true;
                }

                if ($term) {
                    if ($term->getDateFrom()->format('d.m.Y') == $term->getDateTo()->format('d.m.Y') && $term->getDateFrom()->format('d.m.Y') == $dayObj->format('d.m.Y')) {
                        $selectedclass = ' selectedEnd selectedStart';
                    } elseif ($dayObj->format('d.m.Y') == $term->getDateFrom()->format('d.m.Y')) {
                        $selectedclass = ' selectedStart';
                    } else if ($dayObj == $term->getDateTo()) {
                        $selectedclass = ' selectedEnd';
                    } elseif ($dayObj->getTimestamp() > $term->getDateFrom()->getTimestamp() && $dayObj->getTimestamp() < $term->getDateTo()->getTimestamp()) {
                        $selectedclass = ' middleStartEnd';
                    } else {
                        $selectedclass = '';
                    }
                } else {
                    $selectedclass = '';
                }
                $calendar .= '<div class="calendar-cell ' . (($day['actualMonth']) ?: 'calendar-cell-disabled') . $class . $selectedclass . '" id="' . $boat->getLicenceTypeId() . '_' . $dayObj->format('Y/n/j') . '" ' . $js . '>' . $dayObj->format('j') . $occupied . '</div>';
            }
            $calendar .= '</div>';
        }


        //$term = $this->otr->findByBoatStartEndDayAndLicenceType($boatId, $today, $today);
        //}
        $calendar .= '</div><div class="calendar-bottom" id="calendar-bottom">';
        if ($term) {
            $strDate = $term->getDateFrom()->format('d.m.') . ' - ' . $term->getDateTo()->format('d.m.') . ' ' . $term->getDescription();
            $strPrize = number_format($term->getPrize(true), '0', ',', ' ') . ' Kč';
        } else {
            $strDate = '';
            $strPrize = '';
        }
        $calendar .= '';
        $terms = array($term);
        $calendar .= $this->RenderWeekTermsBelowBoatCalendar($terms);
        $calendar .= '</div>';

        $today = new \DateTime();
        $id = $boatId . '_' . $today->format('Y/n/j');
        //$script = '<script type="text/javascript">window.onload = function() {CalendarDayClick(document.getElementById(\'' . $id . '\'));CalendarDayClick(document.getElementById(\'' . $id . '\'));};</script>';
        //$calendar .= $script;

        return $calendar;
    }

    private function getOrderSelectedTerm(): ?\App\Entity\NaPalubuOrderTerm {
        $cartOrder = $this->store->getCartOrder();
        $term = null;
        if ($cartOrder && isset($cartOrder['termId'])) {
            $term = $this->otr->find($cartOrder['termId']);
        }
        return $term;
    }

    public function RenderWeekTermsBelowBoatCalendar($terms): string {
        $calendar = '<div>
            <div class="row">
                            <div class="col-8">
                                    <h5>Vyberte termín plavby:</h5>
                            </div>
                            <div class="col">
                                    <h5>Cena</h5>
                            </div>
                      </div>';
        $term = $this->getOrderSelectedTerm();
        if ($term !== null) {
            $termId = $term->getId();
        } else {
            $termId = 0;
        }
        if ($terms) {
            foreach ($terms as $value) {
                if ($value === null) {
                    continue;
                }
                $checked = '';
                if ($value->getId() === $termId) {
                    $checked = 'checked="checked"';
                }
                $calendar .= '<div class="row"><div class="col-8"><input type="radio" onchange="handleBoatCalendarRadioChange(this);" value="' . $value->getId() . '" id="' . $value->getId() . '" name="selectedTerm" ' . $checked . '/> <label for="' . $value->getId() . '">' . $value->getDateFrom()->format('d.m.') . '-' . $value->getDateTo()->format('d.m.') . ' (' . $value->getDateFromDayShortCut() . '-' . $value->getDateToDayShortCut() . ')</label></div>'
                        . '<div class="col">' . number_format($value->getPrize(true), '0', ',', ' ') . ' Kč' . '</div></div>';
            }
        }
        $calendar .= '</div>';
        return $calendar;
    }

    public function generateCalendar(int $year, int $month, int $licenceType = \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_LICENCE_VMP, $forceDate = false): string {
        $terms = $this->otr->getFirstFreeTermFromNow($licenceType);
        $term = false;
        if ($terms) {
            $term = $terms[0];
            if (!$forceDate) {
                $year = $term->getDateFrom()->format('Y');
                $month = $term->getDateFrom()->format('n');
            }
        }
        $firstDayOfMonth = new \DateTime("$year-$month-01");
        $lastDayOfMonth = (clone $firstDayOfMonth)->modify('last day of this month');
        // Předešlý a následující měsíc
        $previousMonth = (clone $firstDayOfMonth)->modify('last day of previous month');
        $nextMonth = (clone $lastDayOfMonth)->modify('first day of next month');

        $calendar = '<div class="calendar-box"><img src="' . $this->asset->getUrl('images/content/oval3.svg') . '" class="img-fluid oval-left">
            <img src="' . $this->asset->getUrl('images/content/oval2.svg') . '" class="img-fluid oval-right">
        <div class="calendar-heading">
                <i class="fa fa-arrow-left-long calendar-heading-left" onclick="LoadCalendar(\'calendarBox' . $licenceType . '\', ' . $previousMonth->format('Y') . ', ' . $previousMonth->format('n') . ', ' . $licenceType . ', 1);"></i>
                <i class="fa fa-arrow-right-long calendar-heading-right" onclick="LoadCalendar(\'calendarBox' . $licenceType . '\', ' . $nextMonth->format('Y') . ', ' . $nextMonth->format('n') . ', ' . $licenceType . ', 1);"></i>
                <h4 class="h4-blue text-center">' . $this->getMonthNames()[$month] . ' ' . $year . '</h4>
            </div>';

        $calendar .= '<div class="calendar-row">';

        // Vytvořte hlavičku kalendáře s názvy dnů
        foreach ($this->getWeekDays() as $day) {
            $calendar .= '<div class="calendar-cell">' . $day . '</div>';
        }
        $calendar .= '</div>';
        $calendar .= '<div>';

        $daysByWeeks = $this->getCalendarDaysByWeeks($month, $year);
        $startOfCallendar = new \DateTime($daysByWeeks[0][0]['date']);
        $endOfCallendar = new \DateTime($daysByWeeks[count($daysByWeeks) - 1][6]['date']);
        $monthTerms = $terms = $this->otr->findByBoatStartEndDayAndLicenceType(false, $startOfCallendar, $endOfCallendar, $licenceType, true, true);
        $daysTerms = $this->prepareTermsForCalendar($monthTerms, $startOfCallendar, $endOfCallendar);

        $selectedclass = '';
        foreach ($daysByWeeks as $week) {
            $calendar .= '<div class="calendar-row">';
            $weekHasTerm = false;
            foreach ($week as $day) {
                $dayObj = new \DateTime($day['date']);
                $dayFormatted = $dayObj->format('d.m.Y');
                $today = new \DateTime();
                $today->setTime(0, 0, 0);
                $dayObj->setTime(0, 0, 0);
                if (empty($daysTerms[$dayFormatted]) || $dayObj < $today) {
                    $class = ' noTermDay line-through';
                    $occupied = '';
                    $js = '';
                } else {
                    $class = ' freeTermDay';
                    $occupied = '';
                    $js = 'onclick="CalendarDayClick(this);"';
                    $weekHasTerm = true;
                }
                if ($term) {
                    if ($term->getDateFrom()->format('d.m.Y') == $term->getDateTo()->format('d.m.Y') && $term->getDateFrom()->format('d.m.Y') == $dayObj->format('d.m.Y')) {
                        $selectedclass = ' selectedEnd selectedStart';
                    } elseif ($dayObj->format('d.m.Y') == $term->getDateFrom()->format('d.m.Y')) {
                        $selectedclass = ' selectedStart';
                    } else if ($dayObj == $term->getDateTo()) {
                        $selectedclass = ' selectedEnd';
                    } elseif ($dayObj->getTimestamp() > $term->getDateFrom()->getTimestamp() && $dayObj->getTimestamp() < $term->getDateTo()->getTimestamp()) {
                        $selectedclass = ' middleStartEnd';
                    } else {
                        $selectedclass = '';
                    }
                } else {
                    $selectedclass = '';
                }
                $calendar .= '<div class="calendar-cell ' . (($day['actualMonth']) ?: 'calendar-cell-disabled') . $class . $selectedclass . '" id="' . $licenceType . '_' . $dayObj->format('Y/n/j') . '" ' . $js . '>' . $dayObj->format('j') . $occupied . '</div>';
            }
            $calendar .= '</div>';

            $startOfWeek = new \DateTime($week[0]['date']);
            $lastEndDayOfWeek = new \DateTime($week[6]['date']);
            //$terms = $this->otr->findByBoatStartEndDayAndLicenceType(false, $startOfWeek, $lastEndDayOfWeek, $licenceType, true, true);
            //$calendar .= $this->renderWeekTerms($startOfWeek, $lastEndDayOfWeek, $terms);
        }

        $calendar .= '</div></div>';

        $today = new \DateTime();
        $id = $licenceType . '_' . $today->format('Y/n/j');
        //$script = '<script type="text/javascript">window.onload = function() {CalendarDayClick(document.getElementById(\'' . $id . '\'));CalendarDayClick(document.getElementById(\'' . $id . '\'));};</script>';
        //$calendar .= $script;

        return $calendar;
    }

    private function renderWeekTerms(\DateTime $startDay, \DateTime $endDay, $terms, $boatId = null): string {
        $calendar = '';
//$terms = $this->prepareTermsForCalendar($terms, $startDay, $endDay);
        foreach ($terms as $term) {
            $termCalendar = '';
            $currentDay = clone $startDay;
            $termStart = $term->getDateFrom();
            $termEnd = $term->getDateTo();

            $termBoatNameShown = false;
            while ($currentDay <= $endDay) {
                // Pokud je aktuální den součástí termínu
                if ($currentDay >= $termStart && $currentDay <= $termEnd) {
                    $class = 'calendar-cell calendar-cell-fill';
                    $termOrders = $term->getNaPalubuOrders();
                    $colour = 'lightblue'; // Defaultně lightblue
                    // Nastavení barev na základě stavu objednávek a dalších parametrů
                    if ($termOrders->count() > 0) {
                        $class .= ' calendar-cell-darkblue';
                        $colour = 'darkblue';
                    } elseif ($term->isIsLastMinute()) {
                        $class .= ' calendar-cell-red';
                        $colour = 'red';
                    } else {
                        $class .= ' calendar-cell-lightblue';
                        $colour = 'lightblue';
                    }

                    // Kontrola začátku a konce termínu
                    if ($currentDay == $termStart && $currentDay == $termEnd) {
                        $class .= ' calendar-cell-start-end calendar-cell-start-end-' . $colour; // . $colour;
                    } elseif ($currentDay == $termStart) {
                        $class .= ' calendar-cell-start-half calendar-cell-start-half-' . $colour;
                    } elseif ($currentDay == $termEnd) {
                        $class .= ' calendar-cell-end-half calendar-cell-end-half-' . $colour;
                    }

                    $boatDetailLink = $this->urlGenerator->generate('boatDetail', ['id' => $term->getBoat()->getId(), 'year' => $term->getDateFrom()->format('Y'), 'month' => $term->getDateFrom()->format('m')]);
                    $reservationLink = $this->urlGenerator->generate('basket');
                    if ($boatId) {
                        $onclick = 'UpdateSelectedTerm(\'' . $term->getDateFrom()->format('d.m.') . ' - ' . $term->getDateTo()->format('d.m.Y') . ' ' . $term->getDescription() . '\', ' . $term->getPrize(true) . ');';
                        $title = '<span>' . $term->getDescription() . '</span>';
                    } else {
                        $onclick = 'UpdateAvailabilityItem(\'' . $term->getBoat()->getMainImagePicture() . '\', \'' . $term->getBoat()->getName() . '\', \'' . $term->getDateFrom()->format('d.') . ' - ' . $term->getDateTo()->format('d.m.Y') . '\', ' . $term->getPrize(true) . ', \'' . $boatDetailLink . '\', \'' . $reservationLink . '\');';
                        $title = '<span>' . $term->getBoat()->getName() . '</span>';
                    }
                    // Pokud je uprostřed, použije se standardní buňka
                    $termCalendar .= '<div class="' . $class . '" style="cursor: pointer;" onclick="' . $onclick . 'SetTermIdToBasket(' . $term->getId() . ');">';

                    // Přidání popisku, pokud je uprostřed týdne (pro ukázkový text ve středu týdne)
                    if ($term->isDateInTheMiddle($currentDay)) {
                        $termCalendar .= $title;
                    }
                    $termCalendar .= '</div>';
                } else {
                    // Prázdná buňka, pokud aktuální den není součástí termínu
                    $termCalendar .= '<div class="calendar-cell"></div>';
                }

                // Posuneme den o jeden vpřed
                $currentDay->modify('+1 day');
            }

            // Přidáme řádek kalendáře pro aktuální termín
            if (!empty($termCalendar)) {
                $calendar .= '<div class="calendar-row">';
                $calendar .= $termCalendar;
                $calendar .= '</div>';
            }
        }

        return $calendar;
    }

    private function prepareTermsForCalendar($terms, \DateTime $start, \DateTime $end): array {
        $currentDate = clone $start;
        $termDates = [];

        while ($currentDate <= $end) {
            $formattedDate = $currentDate->format('d.m.Y');
            $termDates[$formattedDate] = [];  // Inicializujeme i prázdné dny

            foreach ($terms as $term) {
                if ($term->isInTerm($currentDate)) {
                    $termDates[$formattedDate][] = $term->getId();
                }
            }

            $currentDate->modify('+1 day');
        }
        return $termDates;
    }

    private function renderWeekTermsOdAI(\DateTime $startDay, \DateTime $endDay, $terms, $boatId = null): string {
        $calendar = '';
        $currentWeekTerms = [];
        $currentRowEnd = clone $startDay;

        // Procházení termínů a rozdělení do týdnů
        foreach ($terms as $term) {
            $termStart = $term->getDateFrom();
            $termEnd = $term->getDateTo();

            // Pokud je termín mimo aktuální týden, přidej aktuální týdenní termíny do kalendáře
            if ($termStart > $currentRowEnd) {
                $calendar .= $this->renderTermRow($currentWeekTerms, $startDay, $endDay, $boatId);
                $currentWeekTerms = [];
                $currentRowEnd = (clone $termEnd)->modify('+1 week');
            }

            // Přidáme termín do aktuálního týdne
            $currentWeekTerms[] = $term;
        }

        // Přidání posledního týdne do kalendáře
        if (!empty($currentWeekTerms)) {
            $calendar .= $this->renderTermRow($currentWeekTerms, $startDay, $endDay, $boatId);
        }

        return $calendar;
    }

    private function renderTermRow(array $terms, \DateTime $startDay, \DateTime $endDay, $boatId = null): string {
        $termCalendar = '';
        $currentDay = clone $startDay;

        // Pro každý den v týdnu (od pondělí do neděle)
        while ($currentDay <= $endDay) {
            $cellAdded = false;

            // Procházení všech termínů
            foreach ($terms as $term) {
                $termStart = $term->getDateFrom();
                $termEnd = $term->getDateTo();

                // Zkontroluj, jestli termín pokrývá aktuální den
                if ($currentDay >= $termStart && $currentDay <= $termEnd) {
                    $class = 'calendar-cell calendar-cell-fill';
                    $termOrders = $term->getNaPalubuOrders();
                    $colour = 'lightblue';

                    // Nastavení barvy na základě stavu objednávek a dalších parametrů
                    if ($termOrders->count() > 0) {
                        $class .= ' calendar-cell-darkblue';
                        $colour = 'darkblue';
                    } elseif ($term->isIsLastMinute()) {
                        $class .= ' calendar-cell-red';
                        $colour = 'red';
                    } else {
                        $class .= ' calendar-cell-lightblue';
                        $colour = 'lightblue';
                    }

                    // Kontrola začátku a konce termínu pro `halfstart` a `halfend`
                    if ($currentDay == $termStart && $currentDay == $termEnd) {
                        $class .= ' calendar-cell-start-end' . ($colour ? '-' . $colour : '');
                    } elseif ($currentDay == $termStart) {
                        $class .= ' calendar-cell-start-half' . ($colour ? '-' . $colour : '');
                        $class .= ' calendar-cell-start-half'; // Přidání bez barvy
                    } elseif ($currentDay == $termEnd) {
                        $class .= ' calendar-cell-end-half' . ($colour ? '-' . $colour : '');
                        $class .= ' calendar-cell-end-half'; // Přidání bez barvy
                    }

                    $boatDetailLink = $this->urlGenerator->generate('boatDetail', [
                        'id' => $term->getBoat()->getId(),
                        'year' => $term->getDateFrom()->format('Y'),
                        'month' => $term->getDateFrom()->format('m')
                    ]);
                    $reservationLink = $this->urlGenerator->generate('basket');

                    if ($boatId) {
                        $onclick = 'UpdateSelectedTerm(\'' . $term->getDateFrom()->format('d.m.') . ' - ' . $term->getDateTo()->format('d.m.Y') . ' ' . $term->getDescription() . '\', ' . $term->getPrize(true) . ');';
                        $title = '<span>' . $term->getDescription() . '</span>';
                    } else {
                        $onclick = 'UpdateAvailabilityItem(\'' . $term->getBoat()->getMainImagePicture() . '\', \'' . $term->getBoat()->getName() . '\', \'' . $term->getDateFrom()->format('d.') . ' - ' . $term->getDateTo()->format('d.m.Y') . '\', ' . $term->getPrize(true) . ', \'' . $boatDetailLink . '\', \'' . $reservationLink . '\');';
                        $title = '<span>' . $term->getBoat()->getName() . '</span>';
                    }

                    // Vykreslení buňky s termínem
                    $termCalendar .= '<div class="' . $class . '" style="cursor: pointer;" onclick="' . $onclick . 'SetTermIdToBasket(' . $term->getId() . ');">';
                    if ($term->isDateInTheMiddle($currentDay)) {
                        $termCalendar .= $title;
                    }
                    $termCalendar .= '</div>';
                    $cellAdded = true;
                    break;
                }
            }

            // Pokud žádný termín nevyplňuje buňku, vlož prázdnou buňku
            if (!$cellAdded) {
                $termCalendar .= '<div class="calendar-cell"></div>';
            }

            // Posuneme se na další den
            $currentDay->modify('+1 day');
        }

        // Vrátíme celkový řádek pro termíny
        return '<div class="calendar-row">' . $termCalendar . '</div>';
    }

    public function getCalendarDays($month, $year): array {
        $calendar = [];

        // První den měsíce
        $firstDayOfMonth = new \DateTime("$year-$month-01");

        // Poslední den měsíce
        $lastDayOfMonth = new \DateTime($firstDayOfMonth->format('Y-m-t'));

        // Zjisti číslo dne v týdnu pro první den měsíce (1 = pondělí, 7 = neděle)
        $firstDayOfWeek = $firstDayOfMonth->format('N');

        // Pokud první den není pondělí, přidáme dny z předchozího měsíce
        if ($firstDayOfWeek > 1) {
            // Kolik dní přidat z předchozího měsíce
            $previousDays = $firstDayOfWeek - 1;

            // Zjisti první den předchozího měsíce, který se vejde do týdne
            $lastDayPreviousMonth = clone $firstDayOfMonth;
            $lastDayPreviousMonth->modify('last day of previous month');
            $startDayPreviousMonth = clone $lastDayPreviousMonth;
            $startDayPreviousMonth->modify('-' . ($previousDays - 1) . ' days');

            // Přidáme dny z předchozího měsíce ve správném pořadí
            while ($startDayPreviousMonth <= $lastDayPreviousMonth) {
                $calendar[] = array('date' => $startDayPreviousMonth->format('Y-m-d'), 'actualMonth' => false);
                $startDayPreviousMonth->modify('+1 day');
            }
        }

        // Přidáme dny aktuálního měsíce
        for ($day = 1; $day <= $lastDayOfMonth->format('j'); $day++) {
            $calendar[] = array('date' => $firstDayOfMonth->format('Y-m-d'), 'actualMonth' => true);
            $firstDayOfMonth->modify('+1 day');
        }

        // Zjisti číslo dne v týdnu pro poslední den měsíce
        $lastDayOfWeek = $lastDayOfMonth->format('N');

        // Pokud poslední den není neděle, přidáme dny z následujícího měsíce
        if ($lastDayOfWeek < 7) {
            $nextDays = 7 - $lastDayOfWeek;

            // Zjisti první den následujícího měsíce
            $firstDayNextMonth = clone $lastDayOfMonth;
            $firstDayNextMonth->modify('+1 day');

            // Přidáme dny z následujícího měsíce do kalendáře
            for ($i = 1; $i <= $nextDays; $i++) {
                $calendar[] = array('date' => $firstDayNextMonth->format('Y-m-d'), 'actualMonth' => false);
                $firstDayNextMonth->modify('+1 day');
            }
        }

        return $calendar;
    }

    public function getCalendarDaysByWeeks($month = false, $year = false): array {
        if (!$month) {
            $month = date('m');
        }
        if (!$year) {
            $year = date('Y');
        }
        $days = $this->getCalendarDays($month, $year);
        $weekNum = 0;
        $calendar = array();
        $i = 1;
        foreach ($days as $day) {
            $calendar[$weekNum][] = $day;
            if ($i % 7 == 0) {
                $weekNum++;
            }
            $i++;
        }
        return $calendar;
    }

}
