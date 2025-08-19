<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-4 col-12">
                    <!-- small box -->
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><span id="suhuA">-</span> <sup style="font-size: 20px">C</sup></h3>
                            <p>Suhu Kelas A</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-thermometer-three-quarters"></i>
                        </div>
                    </div>
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><span id="kelembabanA">-</span><sup style="font-size: 20px">%</sup></h3>
                            <p>Kelembapan Kelas A</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tint"></i>
                        </div>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-12">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><span id="suhuB">-</span> <sup style="font-size: 20px">C</sup></h3>
                            <p>Suhu Kelas B</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-thermometer-three-quarters"></i>
                        </div>
                    </div>
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><span id="kelembabanB">-</span><sup style="font-size: 20px">%</sup></h3>
                            <p>Kelembapan Kelas B</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tint"></i>
                        </div>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-12">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><span id="suhuC">-</span> <sup style="font-size: 20px">C</sup></h3>
                            <p>Suhu Kelas C</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-thermometer-three-quarters"></i>
                        </div>
                    </div>
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><span id="kelembabanC">-</span><sup style="font-size: 20px">%</sup></h3>
                            <p>Kelembapan Kelas C</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tint"></i>
                        </div>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-md-12">
                    <!-- Buttons with Icons -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Lampu</h3>
                        </div>
                        <div class="card-body row">
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary btn-block" onclick="publishLampuNyalaA()"><i class="fa fa-lightbulb"></i> Lampu Kelas A Nyala</button>
                                <button type="button" class="btn btn-secondary btn-block" onclick="publishLampuMatiA()"><i class="far fa-lightbulb"></i> Lampu Kelas A Mati</button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary btn-block" onclick="publishLampuNyalaB()"><i class="fa fa-lightbulb"></i> Lampu Kelas B Nyala</button>
                                <button type="button" class="btn btn-secondary btn-block" onclick="publishLampuMatiB()"><i class="far fa-lightbulb"></i> Lampu Kelas B Mati</button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary btn-block" onclick="publishLampuNyalaC()"><i class="fa fa-lightbulb"></i> Lampu Kelas C Nyala</button>
                                <button type="button" class="btn btn-secondary btn-block" onclick="publishLampuMatiC()"><i class="far fa-lightbulb"></i> Lampu Kelas C Mati</button>
                            </div>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

<script src= "https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

<script>
    const clientId = Math.random().toString(16).substr(2, 8);
    const host = 'wss://euryan.cloud.shiftr.io:443';
    const options = {
        keepalive: 30,
        clientId : clientId,
        protocolId: 'MQTT',
        protocolVersion: 4,
        clean: true,
        username: 'euryan',
        password: 'apaajalah',
        reconnectPeriod: 1000,
        connectTimeout: 30 * 1000
    }

    console.log('Menghubungkan ke broker');
    const client = mqtt.connect(host, options)

    client.on('connect', () => {
        console.log('Terhubung:' + clientId);
        client.subscribe("euryan/12345678/#");
        document.getElementById("status").innerHTML = "Terhubung";
      document.getElementById("status").style.color = "blue";
        
    });

    client.on('message', (topic, payload) => {
        const data = payload.toString();
        if(topic === "euryan/12345678/suhuA"){
            document.getElementById("suhuA").innerHTML = data;
        } else if(topic === "euryan/12345678/suhuB"){
            document.getElementById("suhuB").innerHTML = data;
        } else if(topic === "euryan/12345678/suhuC"){
            document.getElementById("suhuC").innerHTML = data;
        } else if(topic === "euryan/12345678/kelembabanA"){
            document.getElementById("kelembabanA").innerHTML = data;
        } else if(topic === "euryan/12345678/kelembabanB"){
            document.getElementById("kelembabanB").innerHTML = data;
        } else if(topic === "euryan/12345678/kelembabanC"){
            document.getElementById("kelembabanC").innerHTML = data;
        }
    });

    function publishLampuNyalaA(){
        client.publish("euryan/12345678/lampu1", "nyala", {qos:1, retain:true});
    }

    function publishLampuMatiA(){
        client.publish("euryan/12345678/lampu1", "mati", {qos:1, retain:true});
    }

    function publishLampuNyalaB(){
        client.publish("euryan/12345678/lampu2", "nyala", {qos:1, retain:true});
    }

    function publishLampuMatiB(){
        client.publish("euryan/12345678/lampu2", "mati", {qos:1, retain:true});
    }

    function publishLampuNyalaC(){
        client.publish("euryan/12345678/lampu3", "nyala", {qos:1, retain:true});
    }

    function publishLampuMatiC(){
        client.publish("euryan/12345678/lampu3", "mati", {qos:1, retain:true});
    }
</script>
