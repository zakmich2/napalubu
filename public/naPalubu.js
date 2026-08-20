function DoAccordion(clicked) {
    $(clicked).next().show();
}
function LoginModal() {
    LoadLoginPage();
    var myModal = new bootstrap.Modal(document.getElementById('loginModal'), {
        keyboard: false
    });
    myModal.toggle();
}

function LoadLoginPage() {
    $.get("/login", function (data) {
        $('#loginModal').html(data);
    });
    $.get("/register", function (data) {
        $('#registerModal').html(data.form_html);
    });
}

function OrderModal(id) {
    $('#ModalOrderContent').html('<img src="/images/loader.gif" width="32" style="max-width:100%; height:auto;"/>');
    LoadOrderDetailPage(id);
    var myModal = new bootstrap.Modal(document.getElementById('ModalOrder'), {
        keyboard: true
    });
    myModal.toggle();
}

function LoadOrderDetailPage(id) {
    $.get("/ucet/objednavky/detail/" + id, function (data) {
        $('#ModalOrderContent').html(data);
    });
}

function ActivateAccountDetails() {
    $('#orders').hide();
    $('#passwordChange').hide();
    $('#accountDetails').show();
}

function ActivatePasswordChange() {
    $('#orders').hide();
    $('#passwordChange').show();
    $('#accountDetails').hide();
}

function ActivateOrders() {
    $('#orders').show();
    $('#passwordChange').hide();
    $('#accountDetails').hide();
}

$(function () {
    LoadLoginPage();
});

function LoadCalendar(id, year, month, licenceTypeId, forceDate = false) {
    document.body.style.cursor = 'wait';
    $('#' + id).load('/calendar/' + year + '/' + month + '/' + licenceTypeId + '/' + forceDate, {}, function (data) {
        document.body.style.cursor = 'default';
    });
    calendarClickCount = 0;
}

function LoadBoatCalendar(id, boatId, year, month, forceDate = false) {
    document.body.style.cursor = 'wait';
    $('#' + id).load('/boat/calendar/' + boatId + '/' + year + '/' + month + '/' + forceDate, {}, function (data) {
        document.body.style.cursor = 'default';
    });
}

function UpdateAvailabilityItem(photoSrc, boatName, termDate, prize, boatDetailHref, reservationHref) {
//    if (!$('#availability-item').length) {
//        $('#calendar').after('<div class="availability-item" id="availability-item"><div class="image"><img id="availPhoto" src="" class="img-fluid w-100 maskMilnik"></div><div class="name"><h4 id="availBoatName"></h4><p id="availTermDate"></p></div><div class="price"><p id="availTermPrize"></p></div><div class="buttons"><a id="availBoatDetailLink" href="" class="btn-my btn-my-blue w-215 lh-60">PROHLÉDNOUT LOĎ</a><a id="availReservationLink" href="" class="btn-my btn-my-red w-215 lh-60">REZERVOVAT</a></div></div>');
//    }
//    $("#availPhoto").attr("src", photoSrc);
//    $("#availBoatName").html(boatName);
//    $("#availTermDate").html("Termín: " + termDate);
//    var formatted = new Intl.NumberFormat('cs-CZ', {style: 'currency', currency: 'CZK', minimumFractionDigits: 0, maximumFractionDigits: 0}).format(prize);
//    formatted = formatted.replace(/\s?CZK/, '');  // Odstraní měnu CZK
//    $("#availTermPrize").html(formatted);
//    $("#availBoatDetailLink").attr("href", boatDetailHref);
//    $("#availReservationLink").attr("href", reservationHref);
    window.location = boatDetailHref + '#calendar';
}

function UpdateSelectedTerm(termDate, termPrize) {
    $("#boatTermDate").html(termDate);
    var formatted = new Intl.NumberFormat('cs-CZ', {style: 'currency', currency: 'CZK', minimumFractionDigits: 0, maximumFractionDigits: 0}).format(termPrize);
    formatted = formatted.replace(/\s?CZK/, '');  // Odstraní měnu CZK
    $("#boatTermPrize").html(formatted + '');
    ScrollElementToPageBottom("calendarBoatButton");
}

function ScrollElementToPageBottom(elementId) {
    const cilovyElement = document.getElementById(elementId);

    const yOffset = cilovyElement.getBoundingClientRect().top + window.pageYOffset - window.innerHeight + cilovyElement.offsetHeight;
    window.scrollTo({
        top: yOffset,
        behavior: "smooth"
    });
}

function SetTermIdToBasket(termId) {
    $.post('/cart/add/' + termId, {}, function (data) {});
}

function handleBoatCalendarRadioChange(radio) {
    SetTermIdToBasket(radio.value);
}

function ClearBasket() {
    $.post('/cart/remove', {}, function (data) {
        location.reload();
    });
}

function ToggleAdditionalService(id) {
    document.body.style.cursor = 'wait';
    var checkbox = document.getElementById('addService_' + id);

    if (checkbox.checked) {
        console.log("Služba s ID " + id + " byla přidána.");
        $.post('/cart/additionalService/add/' + id, {}, function (data) {
            location.reload();
            document.body.style.cursor = 'default';
        });
        // Zde můžeš přidat další logiku pro přidání služby
    } else {
        console.log("Služba s ID " + id + " byla odstraněna.");
        $.post('/cart/additionalService/remove/' + id, {}, function (data) {
            location.reload();
            document.body.style.cursor = 'default';
        });
        // Zde můžeš přidat další logiku pro odstranění služby
    }
}

var calendarClickCount = 0;
function CalendarDayClick(element, boatId = false) {
    calendarClickCount = Number(calendarClickCount) + 1;
    var length = 2; // začínáme na délce 2
    var idPrefix = element.id.substr(0, length);

    while (!idPrefix.endsWith("_") && length <= element.id.length) {
        length++;
        idPrefix = element.id.substr(0, length);
    }
    var idLic = idPrefix.substr(0, 1);
    sessionStorage.idPrefix = idPrefix;
    var id = element.id.substr(2);
    //alert("pocet kliku: " + calendarClickCount + "\ndatum: " + element.id);
    element = document.getElementById(idPrefix + id);
    if (calendarClickCount == 1) {
        clearCalendarSelection();
        console.log('\nprvni klik');
        if (sessionStorage.selectedStart) {
            UnMarkStartDate();
        }
        if (sessionStorage.selectedEnd) {
            UnMarkEndDate();
        }
        SetClassesBetweenSelectedDates(true);
        MarkStartDate(element);
        sessionStorage.selectedStart = id;
    } else if (calendarClickCount == 2) {
        console.log('\ndruhy klik' + element.id);
        MarkEndDate(element);
        sessionStorage.selectedEnd = id;
        SetClassesBetweenSelectedDates();
        calendarClickCount = 0;
        if (boatId) {
            LoadBoatTerms(boatId, sessionStorage.selectedStart, sessionStorage.selectedEnd);
        } else {
            LoadTerms(idLic, sessionStorage.selectedStart, sessionStorage.selectedEnd);
        }
}
/*else if (calendarClickCount == 3) {
 calendarClickCount = 0;
 if (sessionStorage.selectedStart) {
 UnMarkStartDate();
 }
 if (sessionStorage.selectedEnd) {
 UnMarkEndDate();
 }
 SetClassesBetweenSelectedDates(true);
 }*/
}

function ScrollToCallendar() {
    var ele = document.getElementById('calendar');
    if (ele) {
        const yOffset = -260; // uprav podle potřeby, např. -100 nebo -120
        const y = ele.getBoundingClientRect().top + window.pageYOffset + yOffset;
        window.scrollTo({top: y, behavior: 'smooth'});
    }
}

function ScrollToBoatCallendar() {
    var ele = document.getElementById('calendar-bottom');
    if (ele) {
        const yOffset = -460; // uprav podle potřeby, např. -100 nebo -120
        const y = ele.getBoundingClientRect().top + window.pageYOffset + yOffset;
        window.scrollTo({top: y, behavior: 'smooth'});
    }
}

function LoadTerms(idLic, start, end) {
    var termDivId = 'availability-item';
    var termsDiv = document.getElementById(termDivId)
    termsDiv.innerHTML = 'Načítám...';
    $.post("/terminy", {licId: idLic, startDate: start, endDate: end}, function (data) {
        termsDiv.innerHTML = data;
        scroll(termDivId);
    });
}

function LoadBoatTerms(idBoat, start, end) {
    var termDivId = 'calendar-bottom';
    var termsDiv = document.getElementById(termDivId)
    termsDiv.innerHTML = 'Načítám...';
    $.post("/lod/terminy", {boatId: idBoat, startDate: start, endDate: end}, function (data) {
        termsDiv.innerHTML = data;
        ScrollToBoatCallendar();
    });
}

function CheckTermSelected(path) {
    $.post("/cart/term/selected", {}, function (data) {
        if (data) {
            window.location = path;
        } else {
            alert('Není vybrán termín. Nejprve vyberte termín.');
        }
    });
}

function MarkStartDate(element) {
    element.classList.add("selectedStart");
    console.log('MarkStartDate voláno pro:', element);
}

function UnMarkStartDate() {
    var idPrefix = '';
    if (sessionStorage.idPrefix) {
        idPrefix = sessionStorage.idPrefix;
    }
    var start;
    if (sessionStorage.selectedStart) {
        start = new Date(sessionStorage.selectedStart);
    }
    var element = document.getElementById(idPrefix + getDateFormatted(start));
    if (element !== null) {
        element.classList.remove("selectedStart");
    }
}

function MarkEndDate(element) {
    element.classList.add("selectedEnd");
}

function UnMarkEndDate() {
    var idPrefix = '';
    if (sessionStorage.idPrefix) {
        idPrefix = sessionStorage.idPrefix;
    }
    var end;
    if (sessionStorage.selectedEnd) {
        end = new Date(sessionStorage.selectedEnd);
    }
    var element = document.getElementById(idPrefix + getDateFormatted(end));
    if (element !== null) {
        element.classList.remove("selectedEnd");
    }
}

function MarkMiddleDate(element) {
    element.classList.add("middleStartEnd");
}

function UnMarkMiddleDate(element) {
    element.classList.remove("middleStartEnd");
}

function SetClassesBetweenSelectedDates(remove = false) {
    var start;
    if (sessionStorage.selectedStart) {
        start = new Date(sessionStorage.selectedStart);
    }
    var end;
    if (sessionStorage.selectedEnd) {
        end = new Date(sessionStorage.selectedEnd);
    }
    var idPrefix = '';
    if (sessionStorage.idPrefix) {
        idPrefix = sessionStorage.idPrefix;
    }
    let currentDate = new Date(start);
    currentDate.setDate(currentDate.getDate() + 1); // Posuneme o 1 den dopředu, abychom vynechali startDate
    while (currentDate < end) {
        var el = document.getElementById(idPrefix + getDateFormatted(currentDate));
        if (el !== null) {
            if (remove) {
                UnMarkMiddleDate(el);
            } else {
                MarkMiddleDate(el);
            }
        } else {
            console.log(getDateFormatted(currentDate));
        }
        currentDate.setDate(currentDate.getDate() + 1); // Přidáme další den
}
}

function getDateFormatted(date) {
    var strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
    console.log('getDateFormatted: ' + strDate);
    return strDate;
}

function scroll(id) {
    var ele = document.getElementById(id);
    ele.scrollIntoView({behavior: 'smooth', block: 'start'});
}

function isJson(item) {
    let value = typeof item !== "string" ? JSON.stringify(item) : item;
    try {
        value = JSON.parse(value);
    } catch (e) {
        return false;
    }

    return typeof value === "object" && value !== null;
}

function SubmitRegistration() {
    event.preventDefault();

    const form = document.querySelector('form[name="registration_form"]');
    const formData = new FormData(form);
    console.log(form.action);
    $.ajax({
        url: '/register',
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function (data) {
            var html = '';
            if (isJson(data)) {
                if (data.success) {
                    window.location.href = data.redirect_url;
                } else {
                    html = data.form_html;
                }
            } else {
                html = data;
            }
            document.getElementById('registerModal').innerHTML = html;
        }
    });

    return false;
}

function clearCalendarSelection() {
    // najde všechny buňky kalendáře
    const cells = document.querySelectorAll('.calendar-cell');

    cells.forEach(cell => {
        cell.classList.remove('selectedEnd', 'selectedStart', 'middleStartEnd');
    });
}

/**
 * Najde v kalendáři začátek a konec vybraného období a nacte prislusne terminy lodi
 *
 * @param {int} licenceTypeId = 1 pro bez VMP, 2 pro lode s VMP
 * @returns {object} Objekt s daty: { selectedStartDate: 'YYYY/MM/DD', selectedEndDate: 'YYYY/MM/DD' }
 * Pokud prvek není nalezen, hodnota je null.
 */
function LoadTermsByLicenceType(licenceTypeId = 1) {
    // Najde prvek s třídou 'calendar-cell' a 'selectedStart'
    const startElement = document.querySelector('.calendar-cell.selectedStart');

    // Najde prvek s třídou 'calendar-cell' a 'selectedEnd'
    const endElement = document.querySelector('.calendar-cell.selectedEnd');

    let startDate = null;
    let endDate = null;

    // Pokud je startovní prvek nalezen, získej datum z jeho ID
    if (startElement) {
        // ID má tvar '1_YYYY/MM/DD', takže vezmeme část za podtržítkem
        startDate = startElement.id.split('_')[1];
    }

    // Pokud je koncový prvek nalezen, získej datum z jeho ID
    if (endElement) {
        // ID má tvar '1_YYYY/MM/DD', takže vezmeme část za podtržítkem
        endDate = endElement.id.split('_')[1];
    }
    if (startDate && endDate) {
        LoadTerms(licenceTypeId, startDate, endDate);
}
}