<form
x-data="Form"
@submit.prevent="save"
class="p-0 shadow border d-flex flex-column rounded bg-body-tertiary overflow-hidden"
autocomplete="off">
  <span class="p-3 text-center text-light bg-primary mb-3 fw-bold">
    Formulario de Registro
  </span>

  <div class="flex-grow overflow-auto">
    <div style="max-width: 550px;" class="m-auto">
      <?= $this->fetch("./registro/components/form-fields.php") ?>
    </div>
  </div>

  <div class="d-flex flex-col justify-content-between bg-blue-700 p-2 gap-2">
    <span class="text-white/70 text-xs text-center">
      Al continuar con el registro, <span class="text-white">reconoce y acepta</span> nuestra política de tratamiento de datos.
    </span>
    <button
    type="submit"
    class="btn btn-warning btn-sm m-auto d-block">
      Completar registro!
    </button>
  </div>
</form>
