<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HomeStay QR Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.9.0/axios.min.js"
        integrity="sha512-FPlUpimug7gt7Hn7swE8N2pHw/+oQMq/+R/hH/2hZ43VOQ+Kjh25rQzuLyPz7aUWKlRpI7wXbY6+U3oFPGjPOA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    <div class="container" id="app">
        <div class="row">
            <div class="col-lg-12 d-flex justify-content-center align-items-center vh-100">
                <div class="card">
                    <div class="card-header text-center p-3">
                        <h2>HomeStay QR Login</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center align-items-center">
                                <img class="" v-bind:src="qr_url" alt="QR Code">
                            </div>
                        </div>
                        <div class="row p-2">
                            <label>UUID: @{{uuid}} </label>
                            <button class="btn btn-primary mt-2" v-on:click="actionGetUuidToken()">check UUID</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/uuid/8.2.0/uuid.min.js"
        integrity="sha512-X0CJvcClD8EXFn5Oq8BD5lIsznKDfxb0Sf9Wr8MCCTyAEWaAAxr0Jvm3qyofsmN7eSHMZ0PPQGjVKroLAfexrA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.9.0/axios.min.js" integrity="sha512-FPlUpimug7gt7Hn7swE8N2pHw/+oQMq/+R/hH/2hZ43VOQ+Kjh25rQzuLyPz7aUWKlRpI7wXbY6+U3oFPGjPOA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                qr_url: "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=",
                uuid: '',
                interval: null
            },
            mounted() {
                this.taoQrCode();
            },
            methods: {
                taoQrCode() {
                    this.uuid = uuid.v4();
                    this.qr_url = this.qr_url + this.uuid;
                    console.log(id);

                },
                actionGetUuidToken() {
                    var payLoad = {
                        uuid: this.uuid
                    }
                    axios.post("/api/nguoi-dung/get-uuid-token", payLoad)
                    .then((res) => {
                        if(res.data.status){
                            alert(res.data.message);
                            localStorage.setItem("token", res.data.token);
                            window.location.href = "/home";
                        } else {
                            alert("lỗi: " + res.data.token);

                        }
                    })
                }
            }
        });
    </script>
</body>

</html>
