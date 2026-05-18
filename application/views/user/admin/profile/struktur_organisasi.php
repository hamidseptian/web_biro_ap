<div class="container-fluid">
            <div class="row">
              
              <div class="col-xl-12 col-md-12 box-col-12">
                <div class="file-content">
                  <div class="card">
                    <div class="card-body">
                        <div style="width:100%; height: 900px" id="tree"></div>
                      </div>
                </div>
                </div>
              </div>
            </div>
          </div>
<style type=""></style>
<script src="<?php echo base_url() ?>assets/js/orgchart.js"></script>
<script>
//JavaScript


OrgChart.templates.cool = Object.assign({}, OrgChart.templates.ana);
OrgChart.templates.cool.defs = '<filter x="-50%" y="-50%" width="200%" height="200%" filterUnits="objectBoundingBox" id="cool-shadow"><feOffset dx="0" dy="4" in="SourceAlpha" result="shadowOffsetOuter1" /><feGaussianBlur stdDeviation="10" in="shadowOffsetOuter1" result="shadowBlurOuter1" /><feColorMatrix values="0 0 0 0 0   0 0 0 0 0   0 0 0 0 0  0 0 0 0.1 0" in="shadowBlurOuter1" type="matrix" result="shadowMatrixOuter1" /><feMerge><feMergeNode in="shadowMatrixOuter1" /><feMergeNode in="SourceGraphic" /></feMerge></filter>';

OrgChart.templates.cool.size = [410, 120];
OrgChart.templates.cool.node = '<rect filter="url(#cool-shadow)"  x="0" y="0" height="120" width="410" fill="#ffffff" stroke-width="1" stroke="#eeeeee" rx="10" ry="10"></rect><rect fill="#ffffff" x="100" y="10" width="300" height="100" rx="10" ry="10" filter="url(#cool-shadow)"></rect>'
    // + '<image  xlink:href="https://cdn.balkan.app/shared/speedometer.svg" x="110" y="65" width="32" height="32"></image>';

OrgChart.templates.cool.foto = '<clipPath id="{randId}"><rect  fill="#ffffff" stroke="#039BE5" stroke-width="5" x="10" y="10" rx="10" ry="10" width="80" height="100"></rect></clipPath><image preserveAspectRatio="xMidYMid slice" clip-path="url(#{randId})" xlink:href="{val}" x="10" y="10"  width="80" height="100"></image><rect fill="none" stroke="#F57C00" stroke-width="2" x="10" y="10" rx="10" ry="10" width="80" height="100"></rect>';

OrgChart.templates.cool.nama = '<text  style="font-size: 18px;" fill="#afafaf" x="110" y="30">{val}</text>';
OrgChart.templates.cool.jabatan = '<text  style="font-size: 14px; word-break: keep-all;background-color:red"  data-width="280" data-text-overflow="multiline"  fill="#afafaf" x="110" y="55">{val}</text>';
OrgChart.templates.cool.svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="background-color:#F2F2F2;display:block;" width="{w}" height="{h}" viewBox="{viewBox}">{content}</svg>';


var chart;
chart = new OrgChart(document.getElementById('tree'), {
    mouseScrool: OrgChart.action.ctrlZoom,
    enableSearch: false,
     layout: OrgChart.treeRightOffset,
    template: 'cool',
    nodeBinding: {
        nama: 'nama',
        jabatan: 'jabatan',
        jabatan2: 'jabatan2',
        points: 'points',
        performance: 'performance',
        foto: 'foto'
    },
    // nodeMenu: {
    //     details: { text: "Details" },
    //     edit: { text: "Edit" },
    //     add: { text: "Add" },
    //     remove: { text: "Remove" }
    // },
});

chart.load([
    pegawai(1,'',1), //kabiro
    pegawai(2,1,2), //pappw
    pegawai(3,1,3), //ppp
    pegawai(4,1,4), //pappd
    pegawai(5,4,5), //ktu

    pegawai(6,2,7), //fajri
    pegawai(7,2,8), //pen
    pegawai(8,3,9), //nw
    pegawai(9,4,10), //febi
    pegawai(10,2,11), //andi
    pegawai(11,4,12), //piter
    pegawai(12,2,13), //dewi
    pegawai(13,5,14), //lisma
    pegawai(14,4,15), //akmal
    pegawai(15,3,16), //yoval
    pegawai(16,5,17), //zelfi
    pegawai(17,4,18), //novi
    pegawai(18,3,19), //delvi
    pegawai(19,3,20), //rendy
    pegawai(20,5,21), //razi
    pegawai(21,2,22), //yal
    pegawai(22,5,23), //wisa
    pegawai(23,3,24), //zul
    pegawai(24,5,25), //ucok
    pegawai(25,5,26), //syarif
    pegawai(26,5,27), //rio
    pegawai(27,5,28), //revan
    pegawai(28,3,29), //hamid
]);


function pegawai(id_pegawai, pid, id){
            var output ='';
          $.ajax(
            {
              url     : '<?php echo base_url() ?>user/admin/profile/pegawai',
              dataType: 'JSON',
              type    : 'POST',
              data    : { 
                id_pegawai : id_pegawai,
                pid : pid,
                id : id,
                
              },
              async : false,
              success : function(data)
              {
                output  = data;
              },
              error : function(){
                
              }
            });
      return output ; 
}
    </script> 