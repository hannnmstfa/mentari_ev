import "./bootstrap";
import "flowbite";
import "preline";
import { DataTable } from "simple-datatables";
import $ from "jquery";
import Alpine from "alpinejs";
import "./apexcharts";

window.Alpine = Alpine;
window.simpleDatatables = {DataTable};
Alpine.start();
window.$ = window.jQuery = $;
