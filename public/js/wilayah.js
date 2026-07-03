/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./resources/js/wilayah.js ***!
  \*********************************/
var province_id = '';
var regency_id = '';
var district_id = '';
var village_id = '';
var alamatValue = '';
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

// Load Provinces
function loadProvinces() {
  $.ajax({
    url: "/get-provinsi",
    dataType: 'json',
    method: "GET",
    success: function success(data) {
      var value = data.provinces;
      var pilih_provinsi = $('#pilih-provinsi');
      for (var i = 0; i < value.length; i++) {
        var options = "<option value=\"".concat(value[i].id, "\">").concat(value[i].name, "</option>");
        pilih_provinsi.append(options);
      }
    }
  });
}
$('#pilih-provinsi').on('change', function () {
  var selectedOptions = $('#pilih-provinsi').val();
  var value = $('#pilih-provinsi option:selected').text() + ", ";
  if (selectedOptions) {
    $('#myTab #kabupaten-tab').removeAttr('disabled').css('cursor', 'pointer').tab('show');
    alamatValue = value;
    $('#alamat').val(alamatValue);
    province_id = selectedOptions;
    $.ajax({
      url: '/get-kabupaten',
      dataType: 'json',
      method: 'POST',
      data: {
        province_id: province_id
      },
      success: function success(kabupaten) {
        $('#pilih-kabupaten').html("");
        var value = kabupaten.regencies;
        for (var i = 0; i < value.length; i++) {
          var options = "<option value=\"".concat(value[i].id, "\">").concat(value[i].name, "</option>");
          $('#pilih-kabupaten').append(options);
        }
      }
    });
  }
});
$('#pilih-kabupaten').on('change', function () {
  var selectedOptions = $('#pilih-kabupaten').val();
  var provinsi = $('#pilih-provinsi option:selected').text();
  var kabupaten = $('#pilih-kabupaten option:selected').text() + ", ";
  if (selectedOptions) {
    $('#myTab #kecamatan-tab').removeAttr('disabled').css('cursor', 'pointer').tab('show');
    alamatValue = kabupaten + provinsi;
    $('#alamat').val(alamatValue);
    regency_id = selectedOptions;
    $.ajax({
      url: '/get-kecamatan',
      dataType: 'json',
      method: 'POST',
      data: {
        regency_id: regency_id
      },
      success: function success(data) {
        $('#pilih-kecamatan').html("");
        var value = data.districts;
        for (var i = 0; i < value.length; i++) {
          var options = "<option value=\"".concat(value[i].id, "\">").concat(value[i].name, "</option>");
          $('#pilih-kecamatan').append(options);
        }
      }
    });
  }
});
$('#pilih-kecamatan').on('change', function () {
  var selectedOptions = $(this).val();
  var provinsi = $('#pilih-provinsi option:selected').text();
  var kabupaten = $('#pilih-kabupaten option:selected').text() + ", ";
  var Kecamatan = $('#pilih-kecamatan option:selected').text() + ", ";
  if (selectedOptions) {
    $('#myTab #desa-tab').removeAttr('disabled').css('cursor', 'pointer').tab('show');
    alamatValue = Kecamatan + kabupaten + provinsi;
    $('#alamat').val(alamatValue);
    district_id = selectedOptions;
    $.ajax({
      url: '/get-desa',
      dataType: 'json',
      method: 'POST',
      data: {
        district_id: district_id
      },
      success: function success(data) {
        $('#pilih-desa').html("");
        var value = data.villages;
        for (var i = 0; i < value.length; i++) {
          var options = "<option value=\"".concat(value[i].id, "\">").concat(value[i].name, "</option>");
          $('#pilih-desa').append(options);
        }
      }
    });
  }
});
$('#pilih-desa').on('change', function () {
  var selectedOptions = $(this).val();
  var provinsi = $('#pilih-provinsi option:selected').text();
  var kabupaten = $('#pilih-kabupaten option:selected').text() + ", ";
  var Kecamatan = $('#pilih-kecamatan option:selected').text() + ", ";
  var desa = $('#pilih-desa option:selected').text() + ", ";
  if (selectedOptions) {
    alamatValue = desa + Kecamatan + kabupaten + provinsi;
    $('#alamat').val(alamatValue);
  }
});

// Initial Load of Provinces
loadProvinces();
$(document).ready(function () {
  // Untuk mendapatkan kabupaten berdasarkan ID provinsi
  $('#pilih-provinsi').on('change', function () {
    var province_id = $(this).val();
    if (province_id) {
      $.ajax({
        url: '/get-kabupaten/' + province_id,
        // Menggunakan ID di URL
        type: 'GET',
        dataType: 'json',
        success: function success(response) {
          $('#pilih-kabupaten').html('<option value="" disabled selected>Pilih Kabupaten</option>');
          $.each(response.regencies, function (index, regency) {
            $('#pilih-kabupaten').append('<option value="' + regency.id + '">' + regency.name + '</option>');
          });
        }
      });
    }
  });
});
$('#edit').on('click', function () {
  // Mengubah inputan menjadi editable
  $('#name').prop('readonly', false);
  $('#no_hp').prop('readonly', false);
  $('#alamat_detail').prop('readonly', false);

  // Menampilkan tab untuk alamat
  $('#inputAlamat').removeClass('d-none');

  // Menampilkan tombol submit
  $('#submit').removeClass('d-none');

  // Menambahkan margin ke alamat
  $('#addres').addClass('mt-4');
});
$.ajax({
  url: '/get-kabupaten',
  dataType: 'json',
  method: 'POST',
  data: {
    province_id: province_id
  },
  success: function success(kabupaten) {
    console.log('Data Kabupaten:', kabupaten); // Debug hasil dari backend
    if (kabupaten.regencies.length > 0) {
      $('#pilih-kabupaten').html('');
      kabupaten.regencies.forEach(function (regency) {
        var options = "<option value=\"".concat(regency.id, "\">").concat(regency.name, "</option>");
        $('#pilih-kabupaten').append(options);
      });
    } else {
      console.error('Tidak ada data kabupaten.');
    }
  },
  error: function error(xhr, status, _error) {
    console.error('AJAX Error:', xhr.responseText); // Debug jika ada error
  }
});
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});
$('#pilih-kabupaten').html('<option value="" disabled selected>Pilih Kabupaten</option>');
$('#pilih-kecamatan').html('<option value="" disabled selected>Pilih Kecamatan</option>');
$('#pilih-desa').html('<option value="" disabled selected>Pilih Desa</option>');
/******/ })()
;