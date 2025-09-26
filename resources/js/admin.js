import './bootstrap';
import.meta.glob("/resources/images/**/*.{svg,webp,png,jpg,jpeg,ico}", {
    eager: true,
});

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import 'slick-carousel';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
window.ClassicEditor = ClassicEditor;
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

import Chart from "chart.js/auto";
window.Chart = Chart;

import html2canvas from "html2canvas";
window.html2canvas = html2canvas;
