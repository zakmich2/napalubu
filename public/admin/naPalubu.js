function DeleteItem(url, id){
    if (confirm("Opravdu si přejete smazat položku č. " + id + "?") == true){
        window.location = url;
    }
}

function CancelItem(url, id){
    ConfirmAction(url, "Opravdu si přejete stornovat položku č. " + id + "?");
}

function ConfirmAction(url, text){
    if (confirm(text) == true){
        window.location = url;
    }
}