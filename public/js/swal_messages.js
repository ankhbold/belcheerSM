//-------save
function successSaveMessage() {
    Swal.fire({
        text: "Мэдээллийг амжилттай хадгаллаа",
        icon: "success",
        confirmButtonText: "За",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}

function errorSaveMessage() {
    Swal.fire({
        text: "Хадгалах үед алдаа гарлаа",
        icon: "error",
        confirmButtonText: "За",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}

//-------edit
function successEditMessage() {
    Swal.fire({
        text: "Мэдээллийг амжилттай заслаа",
        icon: "success",
        confirmButtonText: "За",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}

//-------delete
//ex: confirmDeletionMessage().then(function(result) {
function confirmDeletionMessage() {
    return Swal.fire({
        text: "Устгахыг зөвшөөрч байна уу?",
        icon: "warning",
        showCancelButton: true,
        buttonsStyling: true,
        confirmButtonText: "Тийм",
        cancelButtonText: "Үгүй",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}

function successDeleteMessage() {
    Swal.fire({
        text: "Мэдээллийг амжилттай устгалаа",
        icon: "success",            
        confirmButtonText: "За",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}

function errorDeleteMessage() {
    Swal.fire({
        text: "Устгах үед алдаа гарлаа",
        icon: "error",
        confirmButtonText: "За",
        confirmButtonColor: "#ea580c",
        width: '25em',
    });
}

function cancelDeleteMessage() {
    Swal.fire({
        text: "Устгахыг зогсоолоо",
        icon: "error",
        confirmButtonText: "За",
        confirmButtonColor: "#ea580c",
        width: '25em',
    });
}

//error
function errorMessage() {
    Swal.fire({
        title: "Алдаа гарлаа.",
        icon: "error",
        confirmButtonText: "За",
        confirmButtonColor: "#ea580c",
    });
}


//custom message
//ex: customMessage("{{ trans('messages.cancel_delete') }}", "error");
function customMessage(title, icon) {
    Swal.fire({
        title: title,
        icon: icon,
        confirmButtonText: "За",
        confirmButtonColor: "#84cc16",
        width: '25em',
    });
}
