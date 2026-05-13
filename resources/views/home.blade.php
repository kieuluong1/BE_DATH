<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    @vite('resources/js/app.js')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <style>
        :root {
            --main-color: #e74c3c;
            --text-color: #fff;
            --hover-btn: #c54132;
            --bg-color: #e74d3ccf;
        }

        .bg {
            background-color: var(--bg-color);
        }

        .logo {
            border-radius: 50%;
            width: 100px;
            height: 100px;
        }

        .one {
            height: 400px;
        }

        .img {
            width: 90%;
            height: 70%;
        }

        .img-child {
            width: 100%;
            height: 270px;
        }

        .btn {
            background-color: var(--main-color);
            color: var(--text-color);
        }

        .btn:hover {
            background-color: var(--hover-btn);
            color: var(--text-color);

        }

        .text {
            color: var(--text-color);
        }

        span {
            color: var(--main-color);
            font-weight: bold;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
</head>

<body>
    <div class="container" id="app">
        <div class="row mt-5 one">
            <div class="col-lg-6 d-flex">
                <div class="p-3">
                    <img src="/img/logoHomeStyle.png" class="logo mb-5" alt="">
                    <h1 class="mb-3">Welcome to <span>DzHomeStay</span></h1>
                    <p class="mb-3">Hòa mình giữa thiên nhiên xanh mát, không gian mở thoáng đãng và thiết kế
                        mộc mạc tinh tế, nơi đây lý tưởng cho các kỳ nghỉ dưỡng gia đình, cặp đôi hoặc nhóm bạn</p>
                    <p>Hãy đến và trải nghiệm cùng chúng tôi</p>
                    <button class="btn mt-4">Khám phá ngay</button>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://i.pinimg.com/736x/22/9c/17/229c1714456a46fcbb81fafed8b9e60c.jpg"
                    class="rounded-5 img " alt="">

            </div>
        </div>
        <div class="row d-flex mt-5">
            <div class="col-lg-12 text-center my-5">
                <h2>Không gian riêng tư – Nghỉ dưỡng theo cách của bạn</h2>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="card" style="height: 466px;">
                    <img src="https://i.pinimg.com/736x/15/46/5b/15465b67a7792284d053a6f37a10995e.jpg"
                        class="card-img-top" style="height: 250px;" alt="Hình ảnh homestay">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Homestay Làng Dừa</h5>
                        <p class="card-text">Nằm giữa thiên nhiên xanh mát, mang đến trải nghiệm
                            nghỉ dưỡng yên bình với kiến trúc nhà gỗ độc đáo và không gian mở hướng vườn.</p>
                        <a href="#" class="btn w-100 mt-auto">Đặt
                            phòng ngay</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card" style="height: 466px;">
                    <img src="https://i.pinimg.com/736x/7a/12/b8/7a12b8cffbe34ba401f990122bf09a25.jpg"
                        class="card-img-top" style="height: 250px;" alt="Hình ảnh homestay">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Homestay Lakeview</h5>
                        <p class="card-text">Ẩn mình bên hồ nước yên bình, Làng Dừa Lakeview mang đến không gian
                            nghỉ dưỡng thư thái giữa thiên nhiên, với lối thiết kế mở và khu vực dùng bữa ngoài trời
                            lý tưởng.</p>
                        <a href="#" class="btn w-100 mt-auto">Đặt
                            phòng ngay</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card" style="height: 466px;">
                    <img src="https://i.pinimg.com/736x/eb/c7/ab/ebc7abc60c47077664aa88f2b3bb0cb4.jpg"
                        class="card-img-top" style="height: 250px;" alt="Hình ảnh homestay">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Homestay Forest Cabin</h5>
                        <p class="card-text">Bao quanh bởi rừng cây xanh mát, Forest Cabin là điểm dừng chân lý
                            tưởng cho những ai tìm kiếm sự tĩnh lặng, với ngôi nhà gỗ ấm cúng và hiên nhà rộng rãi
                            thư giãn.</p>
                        <a href="#" class="btn w-100 mt-auto">Đặt
                            phòng ngay</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-lg-12 text-center my-5">
                <h2>Lựa chọn độc đáo cho kỳ nghỉ trọn vẹn</h2>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-6">
                <img src="https://i.pinimg.com/736x/c6/95/99/c69599c82d9a4a05f3b38acf8b4fd9cb.jpg"
                    class="img img-fluid rounded-3" alt="">
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="https://i.pinimg.com/736x/1e/63/4b/1e634b932d4246db1c708fa8e0433973.jpg"
                                        class="w-100 rounded-start" style="height: 190px;" alt="...">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">Trải nghiệm biệt lập giữa thiên nhiên</h5>
                                        <p class="card-text">Tận hưởng kỳ nghỉ trong căn villa ven hồ yên tĩnh, bao
                                            quanh bởi rừng xanh và không khí trong lành. Không gian lý tưởng cho cặp đôi
                                            hoặc nhóm nhỏ tìm kiếm sự riêng tư và thư giãn.
                                        </p>
                                        <p class="card-text"><small class="text-body-secondary">Last updated 3 mins
                                                ago</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="https://i.pinimg.com/736x/d3/dc/58/d3dc58780d8591678f77f879eb8190e5.jpg"
                                        class="w-100 rounded-start" style="height: 190px;" alt="...">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">Nghỉ dưỡng giữa thiên nhiên hoang sơ</h5>
                                        <p class="card-text">Homestay nhà gỗ truyền thống với lối đi lát đá, bao quanh
                                            bởi ao sen và cây cối xanh mát – nơi lý tưởng để tái tạo năng lượng và tận
                                            hưởng cuộc sống chậm rãi.
                                        </p>
                                        <p class="card-text"><small class="text-body-secondary">Last updated 3 mins
                                                ago</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row bg rounded-3">
            <div class="col-lg-12">
                <div class="row p-3">
                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="">
                            <h2 class="text mb-5">Ẩn mình giữa thiên nhiên xanh mát</h2>
                            <p class="text">Chào đón bạn đến với một chốn dừng chân yên bình – nơi mỗi sáng thức dậy
                                là âm thanh của
                                chim
                                hót và làn gió len lỏi qua tán lá. Thiết kế đậm chất mộc, gần gũi nhưng đầy tiện nghi
                                hiện
                                đại sẽ mang đến cảm giác thư thái trọn vẹn cho kỳ nghỉ của bạn.</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://i.pinimg.com/736x/30/27/9d/30279d5607f08469ffbaa2c9e2af964c.jpg"
                            class="rounded-3 img-child" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.9.0/axios.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            new Vue({
                el: '#app',
                data: {},
                created() {
                    console.log(window.Echo.channel('chat_real_time'));

                    window.Echo.channel('chat_real_time')
                        .listen('.chatRealTime', (data) => {
                            console.log(data);
                        });
                },
                methods: {}
            });
        });
    </script>
</body>

</html>
