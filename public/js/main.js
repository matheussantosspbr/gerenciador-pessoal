function showAlert(icon,title, message){
  Swal.fire({
    title: title,
    text: message,
    icon: icon
  });
}

function showComfirm(icon,title,message){
  Swal.fire({
    title: "isso é um alerta",
    icon: "warning",
    // iconHtml: "",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
    showCancelButton: true,
    showCloseButton: true
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      Swal.fire("Saved!", "", "success");
      return true
    } else if (result.isDismissed) {
      return false;
    }
  })
}

function ajaxDelete(route, data, message, showConfirmButton = false, timer = 1500) {
  Swal.fire({
    title: "Atenção!",
    icon: "warning",
    text: message,
    // iconHtml: "",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
    showCancelButton: true,
    showCloseButton: true
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        method: "DELETE",
        url: route,
        data: {
          data : data,
          _token: "{{ csrf_token() }}"
        },
        success: function (response) {
          Swal.fire({
            title: "Removido com sucesso",
            // text: message,
            icon: 'success',
            showConfirmButton: showConfirmButton,
            timer: timer
          });
        },
        error: function (response) {
          Swal.fire({
            title: "Erro",
            text: "Ouve um erro inesperado",
            icon: 'error',
            showConfirmButton: showConfirmButton,
            timer: timer
          });
        }
      });
    }
  })
}