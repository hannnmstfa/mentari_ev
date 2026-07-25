import "./bootstrap";
import "flowbite";
import "preline";
import { DataTable } from "simple-datatables";
import $ from "jquery";
import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';
import "./apexcharts";

window.Livewire = Livewire;
window.simpleDatatables = {DataTable};
Livewire.start();
window.$ = window.jQuery = $;
