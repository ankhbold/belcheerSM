//popup tsonh haruulah
//ex: toggleModal(false, backdrop, $('#kt_modal_add_household_location'));
function toggleModal(show, backdrop, modal) {
    if (show) {
        modal.removeClass("hidden");
        backdrop.removeClass("hidden");
    } else {
        modal.addClass("hidden");
        backdrop.addClass("hidden");
    }
}
