import $ from 'jquery';
window.$ = window.jQuery = $;

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;
import 'bootstrap/dist/css/bootstrap.min.css';

import DataTable from 'datatables.net';
import 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

if (typeof $.fn.DataTable !== 'function' && typeof DataTable === 'function') {
    $.fn.DataTable = DataTable;
}

import toastr from 'toastr';
import 'toastr/build/toastr.min.css';
window.toastr = toastr;