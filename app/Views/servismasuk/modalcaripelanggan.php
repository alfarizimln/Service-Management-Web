<!-- Modal -->
<div class="modal fade" id="modalcarisparepart" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Silahkan Cari Data Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Silahkan Cari Pelanggan Berdasarkan Nama"
                        id="cari">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="btnCari">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="row viewdetaildatapelanggan"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function cariSparepart() {
        let cari = $('#cari').val();
        $.ajax({
            type: "post",
            url: "/servismasuk/detailCariPelanggan",
            data: {
                cari: cari
            },
            dataType: "json",
            beforeSend:function(){
                $('.viewdetaildatapelanggan').html('<i class=" fa fa-spin fa-spinner"></i>')
            },
            success: function (response) {
                if(response.data){
                    $('.viewdetaildatapelanggan').html(response.data);
                }
            }, error: function (xhr, ajakOption, thrownError) {
                alert(xhr.status + '\n' + thrownError);
            }
        });
    }

    $(document).ready(function () {
        $('#btnCari').click(function (e) { 
            e.preventDefault();
            cariSparepart();
            
        });

        $('#cari').keydown(function (e) { 
            if(e.keyCode=='13'){
                e.preventDefault();
                cariSparepart();
            }
        });
    });
</script>