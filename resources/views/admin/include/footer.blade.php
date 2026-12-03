<!-- footer content -->
<footer>
  <div align="center">
    <p> Created & maintained by <b>Surya Pratap Singh</b></p>
  </div>
  <div class="clearfix"></div>
</footer>
<!-- /footer content -->
</div>
</div>



<!-- NProgress -->
<script src="{{asset('vendors/nprogress/nprogress.js')}}"></script>

<!-- Custom Theme Scripts -->
<!-- <script src="{{asset('build/js/custom.min.js')}}"></script> -->
<script src="{{asset('build/js/custom.js')}}"></script>
<script src="{{asset('vendors/moment/min/moment.min.js')}}"></script>
<script src="{{asset('vendors/bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js')}}"></script>
<script src="{{asset('js/select2.min.js')}}"></script>
<script src="{{asset('js/summernote.js')}}"></script>
<!-- pNotify -->
<script src="{{asset('vendors/pnotify/dist/pnotify.js')}}"></script>
<script src="{{asset('vendors/pnotify/dist/pnotify.buttons.js')}}"></script>
<script src="{{asset('vendors/pnotify/dist/pnotify.nonblock.js')}}"></script>


<script src="{{asset('js/summernote.js')}}"></script>
<script>
  $(document).ready(function () {
    //$('.ui-pnotify ').remove();
  });

  // new PNotify({
  //                                 title: 'Regular Success',
  //                                 text: 'That thing that you were trying to do worked!',
  //                                 type: 'success',
  //                                 styling: 'bootstrap3'
  //                             });
</script>
@if ($message = Session::get('success'))
  <script>
    new PNotify({
      title: "{{ $message }}",
      type: 'success',
      styling: 'bootstrap3'
    });
  </script>
@endif


@if ($message = Session::get('error'))
  <script>
    new PNotify({
      title: "{{ $message }}",
      type: 'error',
      styling: 'bootstrap3'
    });
  </script>
@endif


<script>
  $('#myDatepicker1').datetimepicker({
    format: 'DD'
  });
  $('#myDatepicker2').datetimepicker({
    format: 'DD'
  });
  $('#myDatepicker3').datetimepicker({
    format: 'YYYY-MM-DD HH:mm:00'
  });
  $('#myDatepicker4').datetimepicker({
    format: 'YYYY-MM-DD HH:mm:00'
  });
  $('#myDatepicker5').datetimepicker({

    format: 'hh:mm'
  });
  $('#myDatepicker6').datetimepicker({
    format: 'hh:mm'
  });
</script>
</body>