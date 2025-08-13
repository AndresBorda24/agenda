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

  <div class="bg-gray-100 p-4 text-gray-700 text-xs">
    <p class="mb-3">
      Al proporcionar tus datos personales a través de nuestros formularios físicos o digitales, autorizas de manera previa,
      expresa e informada a Clínica Asotrauma S.A. para recolectar, almacenar, usar, circular, suprimir, actualizar y tratar
      tu información conforme a lo establecido en la <a class="font-bold italic text-gray-800" target="_blank" href="https://lk.asotrauma.com.co/ptd" title="Política de Tratamiento de Datos Personales">
      Política de Tratamiento de Datos Personales </a>.
    </p>
    <p>
      Esta autorización incluye el uso de tus datos para fines administrativos, comerciales, informativos y de contacto,
      en cumplimiento de lo dispuesto por la Ley 1581 de 2012 y demás normas aplicables. Puedes conocer más sobre
      nuestra política solicitándola a <a class="font-bold italic text-gray-800" href="mailto:protecciondedatos@asotrauma.com.co">protecciondedatos@asotrauma.com.co</a>
      o solicitar su consulta en nuestras instalaciones.
    </p>
  </div>

  <div class="d-flex flex-col justify-content-between bg-blue-700 px-4 py-2 gap-2">
    <button
    type="submit"
    class="btn btn-warning btn-sm m-auto d-block">
      Completar registro!
    </button>
  </div>
</form>
