mainApp.controller('chatCon', function ($scope, $http, $sce) {

    google.charts.load('current', {
        'packages': ['geochart'],
        'mapsApiKey': 'AIzaSyD-9tSrke72PouQMnMX-a7eZSW0jkFMBWY' // Replace with your own key
    });

    $scope.trustHtml = function (msg) {
        return $sce.trustAsHtml(msg);
    };

    $scope.countryNames = {
        "AF": { name: "AF-Afghanistan", lat: 33.93911, lng: 67.709953 },
        "AX": { name: "AX-Åland Islands", lat: 60.116667, lng: 19.9 },
        "AL": { name: "AL-Albania", lat: 41.153332, lng: 20.168331 },
        "DZ": { name: "DZ-Algeria", lat: 28.033886, lng: 1.659626 },
        "AS": { name: "AS-American Samoa", lat: -14.270972, lng: -170.132217 },
        "AD": { name: "AD-Andorra", lat: 42.546245, lng: 1.601554 },
        "AO": { name: "AO-Angola", lat: -11.202692, lng: 17.873887 },
        "AI": { name: "AI-Anguilla", lat: 18.220554, lng: -63.068615 },
        "AQ": { name: "AQ-Antarctica", lat: -75.250973, lng: -0.071389 },
        "AG": { name: "AG-Antigua and Barbuda", lat: 17.060816, lng: -61.796428 },
        "AR": { name: "AR-Argentina", lat: -38.416097, lng: -63.616672 },
        "AM": { name: "AM-Armenia", lat: 40.069099, lng: 45.038189 },
        "AW": { name: "AW-Aruba", lat: 12.52111, lng: -69.968338 },
        "AU": { name: "AU-Australia", lat: -25.274398, lng: 133.775136 },
        "AT": { name: "AT-Austria", lat: 47.516231, lng: 14.550072 },
        "AZ": { name: "AZ-Azerbaijan", lat: 40.143105, lng: 47.576927 },
        "BS": { name: "BS-Bahamas", lat: 25.03428, lng: -77.39628 },
        "BH": { name: "BH-Bahrain", lat: 25.930414, lng: 50.637772 },
        "BD": { name: "BD-Bangladesh", lat: 23.684994, lng: 90.356331 },
        "BB": { name: "BB-Barbados", lat: 13.193887, lng: -59.543198 },
        "BY": { name: "BY-Belarus", lat: 53.709807, lng: 27.953389 },
        "BE": { name: "BE-Belgium", lat: 50.503887, lng: 4.469936 },
        "BZ": { name: "BZ-Belize", lat: 17.189877, lng: -88.49765 },
        "BJ": { name: "BJ-Benin", lat: 9.30769, lng: 2.315834 },
        "BM": { name: "BM-Bermuda", lat: 32.321384, lng: -64.75737 },
        "BT": { name: "BT-Bhutan", lat: 27.514162, lng: 90.433601 },
        "BO": { name: "BO-Bolivia", lat: -16.290154, lng: -63.588653 },
        "BA": { name: "BA-Bosnia and Herzegovina", lat: 43.915886, lng: 17.679076 },
        "BW": { name: "BW-Botswana", lat: -22.328474, lng: 24.684866 },
        "BR": { name: "BR-Brazil", lat: -14.235004, lng: -51.92528 },
        "BN": { name: "BN-Brunei Darussalam", lat: 4.535277, lng: 114.727669 },
        "BG": { name: "BG-Bulgaria", lat: 42.733883, lng: 25.48583 },
        "BF": { name: "BF-Burkina Faso", lat: 12.238333, lng: -1.561593 },
        "BI": { name: "BI-Burundi", lat: -3.373056, lng: 29.918886 },
        "KH": { name: "KH-Cambodia", lat: 12.565679, lng: 104.990963 },
        "CM": { name: "CM-Cameroon", lat: 3.848, lng: 11.502075 },
        "CA": { name: "CA-Canada", lat: 56.130366, lng: -106.346771 },
        "CV": { name: "CV-Cape Verde", lat: 16.002082, lng: -24.013197 },
        "KY": { name: "KY-Cayman Islands", lat: 19.3133, lng: -81.2546 },
        "CF": { name: "CF-Central African Republic", lat: 6.611111, lng: 20.939444 },
        "TD": { name: "TD-Chad", lat: 15.454166, lng: 18.732207 },
        "CL": { name: "CL-Chile", lat: -35.675147, lng: -71.542969 },
        "CN": { name: "CN-China", lat: 35.86166, lng: 104.195397 },
        "CO": { name: "CO-Colombia", lat: 4.570868, lng: -74.297333 },
        "KM": { name: "KM-Comoros", lat: -11.875001, lng: 43.872219 },
        "CG": { name: "CG-Congo", lat: -0.228021, lng: 15.827659 },
        "CD": { name: "CD-Congo (Democratic Republic of the)", lat: -4.038333, lng: 21.758664 },
        "CK": { name: "CK-Cook Islands", lat: -21.236736, lng: -159.777671 },
        "CR": { name: "CR-Costa Rica", lat: 9.748917, lng: -83.753428 },
        "CI": { name: "CI-Côte d'Ivoire", lat: 7.539989, lng: -5.54708 },
        "HR": { name: "HR-Croatia", lat: 45.1, lng: 15.2 },
        "CU": { name: "CU-Cuba", lat: 21.521757, lng: -77.781167 },
        "CY": { name: "CY-Cyprus", lat: 35.126413, lng: 33.429859 },
        "CZ": { name: "CZ-Czechia", lat: 49.817492, lng: 15.472962 },
        "DK": { name: "DK-Denmark", lat: 56.26392, lng: 9.501785 },
        "DJ": { name: "DJ-Djibouti", lat: 11.825138, lng: 42.590275 },
        "DM": { name: "DM-Dominica", lat: 15.414999, lng: -61.370976 },
        "DO": { name: "DO-Dominican Republic", lat: 18.735693, lng: -70.162651 },
        "EC": { name: "EC-Ecuador", lat: -1.831239, lng: -78.183406 },
        "EG": { name: "EG-Egypt", lat: 26.820553, lng: 30.802498 },
        "SV": { name: "SV-El Salvador", lat: 13.794185, lng: -88.89653 },
        "GQ": { name: "GQ-Equatorial Guinea", lat: 1.650801, lng: 10.267894 },
        "ER": { name: "ER-Eritrea", lat: 15.179384, lng: 39.782334 },
        "EE": { name: "EE-Estonia", lat: 58.595272, lng: 25.013607 },
        "ET": { name: "ET-Ethiopia", lat: 9.145, lng: 40.489673 },
        "FJ": { name: "FJ-Fiji", lat: -16.578193, lng: 179.414413 },
        "FI": { name: "FI-Finland", lat: 61.92411, lng: 25.748151 },
        "FR": { name: "FR-France", lat: 46.603354, lng: 1.888334 },
        "GA": { name: "GA-Gabon", lat: -0.803689, lng: 11.609444 },
        "GM": { name: "GM-Gambia", lat: 13.443182, lng: -15.310139 },
        "GE": { name: "GE-Georgia", lat: 42.315407, lng: 43.356892 },
        "DE": { name: "DE-Germany", lat: 51.165691, lng: 10.451526 },
        "GH": { name: "GH-Ghana", lat: 7.946527, lng: -1.023194 },
        "GR": { name: "GR-Greece", lat: 39.074208, lng: 21.824312 },
        "GL": { name: "GL-Greenland", lat: 71.706936, lng: -42.604303 },
        "GD": { name: "GD-Grenada", lat: 12.262776, lng: -61.604171 },
        "GU": { name: "GU-Guam", lat: 13.444304, lng: 144.793731 },
        "GT": { name: "GT-Guatemala", lat: 15.783471, lng: -90.230759 },
        "GN": { name: "GN-Guinea", lat: 9.945587, lng: -9.696645 },
        "GW": { name: "GW-Guinea-Bissau", lat: 11.803749, lng: -15.180413 },
        "GY": { name: "GY-Guyana", lat: 4.860416, lng: -58.93018 },
        "HT": { name: "HT-Haiti", lat: 18.971187, lng: -72.285215 },
        "HN": { name: "HN-Honduras", lat: 15.199999, lng: -86.241905 },
        "HK": { name: "HK-Hong Kong", lat: 22.396428, lng: 114.109497 },
        "HU": { name: "HU-Hungary", lat: 47.162494, lng: 19.503304 },
        "IS": { name: "IS-Iceland", lat: 64.963051, lng: -19.020835 },
        "IN": { name: "IN-India", lat: 20.593684, lng: 78.96288 },
        "ID": { name: "ID-Indonesia", lat: -0.789275, lng: 113.921327 },
        "IR": { name: "IR-Iran", lat: 32.427908, lng: 53.688046 },
        "IQ": { name: "IQ-Iraq", lat: 33.223191, lng: 43.679291 },
        "IE": { name: "IE-Ireland", lat: 53.41291, lng: -8.24389 },
        "IL": { name: "IL-Israel", lat: 31.046051, lng: 34.851612 },
        "IT": { name: "IT-Italy", lat: 41.87194, lng: 12.56738 },
        "JM": { name: "JM-Jamaica", lat: 18.109581, lng: -77.297508 },
        "JP": { name: "JP-Japan", lat: 36.204824, lng: 138.252924 },
        "JO": { name: "JO-Jordan", lat: 30.585164, lng: 36.238414 },
        "KZ": { name: "KZ-Kazakhstan", lat: 48.019573, lng: 66.923684 },
        "KE": { name: "KE-Kenya", lat: -0.023559, lng: 37.906193 },
        "KI": { name: "KI-Kiribati", lat: -3.370417, lng: -168.734039 },
        "KP": { name: "KP-North Korea", lat: 40.339852, lng: 127.510093 },
        "KR": { name: "KR-South Korea", lat: 35.907757, lng: 127.766922 },
        "KW": { name: "KW-Kuwait", lat: 29.3375, lng: 47.6581 },
        "KG": { name: "KG-Kyrgyzstan", lat: 41.20438, lng: 74.766098 },
        "LA": { name: "LA-Laos", lat: 19.85627, lng: 102.495496 },
        "LV": { name: "LV-Latvia", lat: 56.879635, lng: 24.603189 },
        "LB": { name: "LB-Lebanon", lat: 33.854721, lng: 35.862285 },
        "LS": { name: "LS-Lesotho", lat: -29.609988, lng: 28.233608 },
        "LR": { name: "LR-Liberia", lat: 6.428055, lng: -9.429499 },
        "LY": { name: "LY-Libya", lat: 26.3351, lng: 17.228331 },
        "LI": { name: "LI-Liechtenstein", lat: 47.166, lng: 9.555373 },
        "LT": { name: "LT-Lithuania", lat: 55.169438, lng: 23.881275 },
        "LU": { name: "LU-Luxembourg", lat: 49.815273, lng: 6.129583 },
        "MO": { name: "MO-Macau", lat: 22.198745, lng: 113.543873 },
        "MK": { name: "MK-North Macedonia", lat: 41.608635, lng: 21.745275 },
        "MG": { name: "MG-Madagascar", lat: -18.766947, lng: 46.869107 },
        "MW": { name: "MW-Malawi", lat: -13.254308, lng: 34.301525 },
        "MY": { name: "MY-Malaysia", lat: 4.210484, lng: 101.975766 },
        "MV": { name: "MV-Maldives", lat: 3.202778, lng: 73.22068 },
        "ML": { name: "ML-Mali", lat: 17.570692, lng: -3.996166 },
        "MT": { name: "MT-Malta", lat: 35.937496, lng: 14.375416 },
        "MH": { name: "MH-Marshall Islands", lat: 7.131474, lng: 171.184478 },
        "MQ": { name: "MQ-Martinique", lat: 14.641528, lng: -61.024174 },
        "MR": { name: "MR-Mauritania", lat: 21.00789, lng: -10.940835 },
        "MU": { name: "MU-Mauritius", lat: -20.348404, lng: 57.552152 },
        "YT": { name: "YT-Mayotte", lat: -12.8275, lng: 45.166244 },
        "MX": { name: "MX-Mexico", lat: 23.634501, lng: -102.552784 },
        "FM": { name: "FM-Micronesia (Federated States of)", lat: 7.425554, lng: 150.550812 },
        "MD": { name: "MD-Moldova", lat: 47.411631, lng: 28.369885 },
        "MC": { name: "MC-Monaco", lat: 43.750298, lng: 7.412841 },
        "MN": { name: "MN-Mongolia", lat: 46.862496, lng: 103.846656 },
        "ME": { name: "ME-Montenegro", lat: 42.708678, lng: 19.37439 },
        "MS": { name: "MS-Montserrat", lat: 16.742498, lng: -62.187366 },
        "MA": { name: "MA-Morocco", lat: 31.791702, lng: -7.09262 },
        "MZ": { name: "MZ-Mozambique", lat: -18.665695, lng: 35.529562 },
        "MM": { name: "MM-Myanmar", lat: 21.913965, lng: 95.956223 },
        "NA": { name: "NA-Namibia", lat: -22.95764, lng: 18.49041 },
        "NR": { name: "NR-Nauru", lat: -0.522778, lng: 166.931503 },
        "NP": { name: "NP-Nepal", lat: 28.394857, lng: 84.124008 },
        "NL": { name: "NL-Netherlands", lat: 52.132633, lng: 5.291266 },
        "NC": { name: "NC-New Caledonia", lat: -20.904305, lng: 165.618042 },
        "NZ": { name: "NZ-New Zealand", lat: -40.900557, lng: 174.885971 },
        "NI": { name: "NI-Nicaragua", lat: 12.865416, lng: -85.207229 },
        "NE": { name: "NE-Niger", lat: 17.607789, lng: 8.081666 },
        "NG": { name: "NG-Nigeria", lat: 9.081999, lng: 8.675277 },
        "NU": { name: "NU-Niue", lat: -19.054445, lng: -169.867233 },
        "NF": { name: "NF-Norfolk Island", lat: -29.040835, lng: 167.954712 },
        "MP": { name: "MP-Northern Mariana Islands", lat: 17.33083, lng: 145.38469 },
        "NO": { name: "NO-Norway", lat: 60.472024, lng: 8.468946 },
        "OM": { name: "OM-Oman", lat: 21.512583, lng: 55.923255 },
        "PK": { name: "PK-Pakistan", lat: 30.375321, lng: 69.345116 },
        "PW": { name: "PW-Palau", lat: 7.51498, lng: 134.58252 },
        "PA": { name: "PA-Panama", lat: 8.537981, lng: -80.782127 },
        "PG": { name: "PG-Papua New Guinea", lat: -6.314993, lng: 143.95555 },
        "PY": { name: "PY-Paraguay", lat: -23.442503, lng: -58.443832 },
        "PE": { name: "PE-Peru", lat: -9.189967, lng: -75.015152 },
        "PH": { name: "PH-Philippines", lat: 12.879721, lng: 121.774017 },
        "PN": { name: "PN-Pitcairn Islands", lat: -25.066667, lng: -130.100000 },
        "PL": { name: "PL-Poland", lat: 51.919438, lng: 19.145136 },
        "PT": { name: "PT-Portugal", lat: 39.399872, lng: -8.224454 },
        "PR": { name: "PR-Puerto Rico", lat: 18.220833, lng: -66.590149 },
        "QA": { name: "QA-Qatar", lat: 25.354826, lng: 51.183884 },
        "RE": { name: "RE-Réunion", lat: -21.115141, lng: 55.536384 },
        "RO": { name: "RO-Romania", lat: 45.943161, lng: 24.96676 },
        "RU": { name: "RU-Russia", lat: 61.52401, lng: 105.318756 },
        "RW": { name: "RW-Rwanda", lat: -1.940278, lng: 29.873888 }
    };


    $scope.titles = [
        { key: "Unique Visiters", value: "0" },
        { key: "Total Visits", value: "0" },
        { key: "Total Pageviews", value: "0" },
        { key: "View Per Visits", value: "0" },
        { key: "Bounce Rate", value: "0" },
        { key: "Visit Duration", value: "0" }
    ];

    $scope.getFDate = function (dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "short"
        });
    }

    $scope.isChat = 0;

    $scope.open_chat = function () {
        if ($scope.isChat == 1) {
            $scope.isChat = 0;
        }
        else {
            $scope.isChat = 1;
        }
    }

    $scope.page_no2 = 0;
    $scope.graph_limit = 10;
    $scope.total = 0;
    $scope.tdevices = 0;

    $scope.setPageNo = function ($pno) {
        $scope.page_no2 = $pno;
        $scope.initGrph();
    }

    $scope.page_no3 = 0;
    $scope.graph_limit1 = 4;
    $scope.total1 = 0;
    $scope.countries1 = [];

    $scope.setPageNo1 = function ($pno) {
        $scope.page_no3 = $pno;
        $scope.setCountryPageData();
    }

    $scope.page_no4 = 0;
    $scope.graph_limit2 = 4;
    $scope.total2 = 0;
    $scope.devices2 = [];

    $scope.setPageNo2 = function ($pno) {
        $scope.page_no4 = $pno;
        $scope.setDevicePageData();
    }

    $scope.page_no5 = 0;
    $scope.graph_limit3 = 6;
    $scope.total3 = 0;
    $scope.top_sources = [];

    $scope.setPageNo3 = function ($pno) {
        $scope.page_no5 = $pno;
        $scope.setTopSourcesData();
    }

    $scope.setTopSourcesData = function () {
        var fromIndex = $scope.page_no5 * $scope.graph_limit3;
        var toIndex = (fromIndex + $scope.graph_limit3) - 1;

        $scope.total3 = Math.ceil(this.report_dt.sources.length / $scope.graph_limit3);

        $scope.top_sources = $scope.sources.slice(fromIndex, toIndex);
    }

    $scope.page_no6 = 0;
    $scope.graph_limit4 = 5;
    $scope.total4 = 0;
    $scope.top_pages = [];

    $scope.setPageNo4 = function ($pno) {
        $scope.page_no6 = $pno;
        $scope.setTopPagesData();
    }

    $scope.setTopPagesData = function () {
        var fromIndex = $scope.page_no6 * $scope.graph_limit4;
        var toIndex = (fromIndex + $scope.graph_limit4) - 1;

        $scope.total4 = Math.ceil(this.report_dt.sources1.length / $scope.graph_limit4);

        $scope.top_pages = $scope.sources1.slice(fromIndex, toIndex);
    }

    $scope.initGrph = function () {

        var el = document.getElementById("performanceLine");
        if (el) {
            el.innerHTML = "";
        }

        var el = document.getElementById("status-summary");
        if (el) {
            el.innerHTML = "";
        }

        var el = document.getElementById("visitperday");
        if (el) {
            el.innerHTML = "";
        }

        var el = document.getElementById("totalVisitors");
        if (el) {
            el.innerHTML = "";
        }

        const labels = this.report_dt.timeseries_events.map(e => $scope.getFDate(e.date));
        const eventsData = this.report_dt.timeseries_events.map(e => e.visitors);
        const pageviewsData = this.report_dt.timeseries_pageviews.map(e => e.visitors);

        const performanceLine = document.getElementById("performanceLine");
        try {
            if (performanceLine) {

                const ctx = performanceLine;
                const graphGradient = performanceLine.getContext('2d');
                const graphGradient2 = performanceLine.getContext('2d');

                const saleGradientBg = graphGradient.createLinearGradient(5, 0, 5, 100);
                saleGradientBg.addColorStop(0, 'rgba(26, 115, 232, 0.18)');
                saleGradientBg.addColorStop(1, 'rgba(26, 115, 232, 0.02)');

                const saleGradientBg2 = graphGradient2.createLinearGradient(100, 0, 50, 150);
                saleGradientBg2.addColorStop(0, 'rgba(0, 208, 255, 0.19)');
                saleGradientBg2.addColorStop(1, 'rgba(0, 208, 255, 0.03)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Events',
                                data: eventsData,
                                backgroundColor: saleGradientBg,
                                borderColor: ['#1F3BB3'],
                                borderWidth: 1.5,
                                fill: true,
                                pointBorderWidth: 1,
                                pointRadius: [4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4],
                                pointHoverRadius: [2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2],
                                pointBackgroundColor: Array(13).fill('#1F3BB3'),
                                pointBorderColor: Array(13).fill('#fff'),
                            },
                            {
                                label: 'Page Views',
                                data: pageviewsData,
                                backgroundColor: saleGradientBg2,
                                borderColor: ['#52CDFF'],
                                borderWidth: 1.5,
                                fill: true,
                                pointBorderWidth: 1,
                                pointRadius: [0, 0, 0, 4, 0],
                                pointHoverRadius: [0, 0, 0, 2, 0],
                                pointBackgroundColor: Array(13).fill('#52CDFF'),
                                pointBorderColor: Array(13).fill('#fff'),
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        elements: { line: { tension: 0.4 } },
                        scales: {
                            y: {
                                border: { display: false },
                                grid: { display: true, color: "#F0F0F0", drawBorder: false },
                                ticks: {
                                    beginAtZero: false,
                                    autoSkip: true,
                                    maxTicksLimit: 4,
                                    color: "#6B778C",
                                    font: { size: 10 }
                                }
                            },
                            x: {
                                border: { display: false },
                                grid: { display: false, drawBorder: false },
                                ticks: {
                                    beginAtZero: false,
                                    autoSkip: true,
                                    maxTicksLimit: 7,
                                    color: "#6B778C",
                                    font: { size: 10 }
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    },
                    plugins: [{
                        afterDatasetUpdate: function (chart) {
                            const chartId = chart.canvas.id;
                            const legendId = `${chartId}-legend`;
                            const ul = document.createElement('ul');

                            chart.data.datasets.forEach(dataset => {
                                ul.innerHTML += `
            <li>
              <span style="background-color: ${dataset.borderColor}"></span>
              ${dataset.label}
            </li>
          `;
                            });

                            document.getElementById(legendId).appendChild(ul);
                        }
                    }]
                });

            }
        } catch ($e) {
            alert($e + "");
        }

        const statusSummaryCanvas = document.getElementById("status-summary");

        if (statusSummaryCanvas) {


            const ctx = statusSummaryCanvas.getContext("2d");

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: '# of views',
                        data: pageviewsData,
                        backgroundColor: "#ffcc00",
                        borderColor: ['#01B6A0'],
                        borderWidth: 2,
                        fill: false, // no fill under line
                        pointBorderWidth: 0,
                        pointRadius: [0, 0, 0, 0, 0, 0],
                        pointHoverRadius: [0, 0, 0, 0, 0, 0],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    elements: {
                        line: { tension: 0.4 }
                    },
                    scales: {
                        y: {
                            border: { display: false },
                            display: false,
                            grid: { display: false }
                        },
                        x: {
                            border: { display: false },
                            display: false,
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        const total23 = $scope.tsources + $scope.tpages;

        const totalVisitorsEl = document.getElementById('totalVisitors');

        if (totalVisitorsEl) {
            const bar = new ProgressBar.Circle(totalVisitorsEl, {
                color: '#fff',
                strokeWidth: 15,
                trailWidth: 15,
                easing: 'easeInOut',
                duration: 1400,
                text: {
                    autoStyleContainer: false
                },
                from: {
                    color: '#52CDFF',
                    width: 15
                },
                to: {
                    color: '#677ae4',
                    width: 15
                },
                step: function (state, circle) {
                    circle.path.setAttribute('stroke', state.color);
                    circle.path.setAttribute('stroke-width', state.width);

                    const value = Math.round(circle.value() * 100);
                    circle.setText(value === 0 ? '' : value);
                }
            });

            bar.text.style.fontSize = '0rem';
            bar.animate(($scope.tsources / total23)); // Animate from 0 to 64%
        }

        const visitPerDayEl = document.getElementById('visitperday');

        if (visitPerDayEl) {
            const bar1 = new ProgressBar.Circle(visitPerDayEl, {
                color: '#fff',
                strokeWidth: 15,
                trailWidth: 15,
                easing: 'easeInOut',
                duration: 1400,
                text: {
                    autoStyleContainer: false
                },
                from: {
                    color: '#34B1AA',
                    width: 15
                },
                to: {
                    color: '#677ae4',
                    width: 15
                },
                step: function (state, circle) {
                    circle.path.setAttribute('stroke', state.color);
                    circle.path.setAttribute('stroke-width', state.width);

                    const value = Math.round(circle.value() * 100);
                    circle.setText(value === 0 ? '' : value);
                }
            });

            bar1.text.style.fontSize = '0rem';
            bar1.animate(($scope.tpages / total23));
        }




    }

    $scope.getChartColorsArray = function (chartId) {
        if (document.getElementById(chartId) !== null) {
            var colors = document.getElementById(chartId).getAttribute("data-colors");
            if (colors) {
                colors = JSON.parse(colors);
                return colors.map(function (value) {
                    var newValue = value.replace(" ", "");
                    if (newValue.indexOf(",") === -1) {
                        var color = getComputedStyle(document.documentElement).getPropertyValue(newValue);
                        if (color) return color;
                        else return newValue;;
                    } else {
                        var val = value.split(',');
                        if (val.length == 2) {
                            var rgbaColor = getComputedStyle(document.documentElement).getPropertyValue(val[0]);
                            rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                            return rgbaColor;
                        } else {
                            return newValue;
                        }
                    }
                });
            } else {
                console.warn('data-colors Attribute not found on:', chartId);
            }
        }
    }

    $scope.setCountryPageData = function () {
        var fromIndex = $scope.page_no3 * $scope.graph_limit1;
        var toIndex = (fromIndex + $scope.graph_limit1) - 1;

        $scope.total1 = Math.ceil(this.report_dt.countries.length / $scope.graph_limit1);

        $scope.countries1 = $scope.countries.slice(fromIndex, toIndex);
    }

    $scope.setDevicePageData = function () {
        var fromIndex = $scope.page_no4 * $scope.graph_limit2;
        var toIndex = (fromIndex + $scope.graph_limit2) - 1;

        $scope.total2 = Math.ceil($scope.devices1.length / $scope.graph_limit2);

        $scope.devices2 = $scope.devices.slice(fromIndex, toIndex);
    }

    $scope.initGrph1 = function () {
        const el = document.getElementById("marketingOverview");
        if (el) {
            el.innerHTML = "";
        }

        $scope.tcountries = $scope.report_dt.sources.length;


        $scope.setCountryPageData();

        const labels = $scope.report_dt.sources.map(e => e.source);
        const eventsData = $scope.report_dt.sources.map(e => e.visitors);
        const eventsData1 = $scope.report_dt.sources_pageviews.map(e => e.visitors);

        const marketingOverviewCanvas = document.getElementById('marketingOverview');

        if (marketingOverviewCanvas) {
            // Destroy existing chart if it exists
            const existingChart = Chart.getChart(marketingOverviewCanvas);
            if (existingChart) existingChart.destroy();

            new Chart(marketingOverviewCanvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Sources',
                            data: eventsData,
                            backgroundColor: "#52CDFF",
                            borderColor: ['#52CDFF'],
                            borderWidth: 0,
                            barPercentage: 0.35,
                            fill: true,
                        },
                        {
                            label: 'Pageviews',
                            data: eventsData1,
                            backgroundColor: "#1F3BB3",
                            borderColor: ['#1F3BB3'],
                            borderWidth: 0,
                            barPercentage: 0.35,
                            fill: true,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    elements: { line: { tension: 0.4 } },
                    scales: {
                        y: {
                            border: { display: false },
                            grid: { display: true, drawTicks: false, color: "#F0F0F0", zeroLineColor: '#F0F0F0' },
                            ticks: { beginAtZero: false, autoSkip: true, maxTicksLimit: 4, color: "#6B778C", font: { size: 10 } }
                        },
                        x: {
                            border: { display: false },
                            stacked: true,
                            grid: { display: false, drawTicks: false },
                            ticks: { beginAtZero: false, autoSkip: true, maxTicksLimit: 7, color: "#6B778C", font: { size: 10 } }
                        }
                    },
                    plugins: { legend: { display: false } }
                },
                plugins: [{
                    afterDatasetUpdate: function (chart) {
                        const chartId = chart.canvas.id;
                        const legendId = `${chartId}-legend`;
                        const legendContainer = document.getElementById(legendId);
                        if (!legendContainer) return;

                        // Clear previous legend
                        legendContainer.innerHTML = '';

                        const ul = document.createElement('ul');
                        chart.data.datasets.forEach(dataset => {
                            ul.innerHTML += `
            <li>
              <span style="background-color: ${dataset.borderColor}"></span>
              ${dataset.label}
            </li>
          `;
                        });

                        legendContainer.appendChild(ul);
                    }
                }]
            });
        }

        google.charts.setOnLoadCallback($scope.drawRegionsMap());

    }

    $scope.drawRegionsMap = function () {

        var arr = [];
        arr.push(['Country', 'Visitors']);

        for (var x = 0; x < $scope.countries.length; x++) {
            var countryCode = $scope.countries[x].country;      // e.g., 'US', 'DE'
            var visitors = $scope.countries[x].visitors;       // visitor count
            var fullName = $scope.countryNames[countryCode].name || '';
            var countryName = fullName.includes('-') ? fullName.split('-')[1] : fullName;// lookup full country name

            arr.push([countryName, visitors]);
        }
        console.log(arr);

        const data = google.visualization.arrayToDataTable(arr);

        const options = {
            colorAxis: {
                colors: ['#76C1FA', '#63CF72', '#F36368', '#FABA66']
            }
        };

        const chart = new google.visualization.GeoChart(document.getElementById('regions-chart'));
        chart.draw(data, options);

        // Optional: redraw on window resize for responsiveness
        $window.addEventListener('resize', function () {
            chart.draw(data, options);
        });

    }

    $scope.initGrph2 = function () {
        var el = document.getElementById("doughnutChart");
        if (el) {
            el.innerHTML = "";
        }
        if ($scope.devices.length > 5) {
            $scope.devices1 = $scope.devices.slice(0, 4);
        }
        else {
            $scope.devices1 = $scope.devices
        }

        for (var x = 0; x < $scope.devices.length; x++) {
            var tmp = $scope.devices[x];
            if (tmp != null && tmp != undefined) {
                $scope.tdevices = $scope.tdevices + parseInt(tmp.visitors + "");
            }
        }

        try {
            $scope.setDevicePageData();
        } catch ($e) {
            // alert($e + "");
        }
        const labels = $scope.devices.map(e => e.browser);
        const eventsData = $scope.devices.map(e => e.visitors);


        const doughnutChartCanvas = document.getElementById('doughnutChart');

        if (doughnutChartCanvas) {


            new Chart(doughnutChartCanvas, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: eventsData,
                        backgroundColor: ["#1F3BB3", "#FDD0C7", "#52CDFF", "#81DADA"],
                        borderColor: ["#1F3BB3", "#FDD0C7", "#52CDFF", "#81DADA"]
                    }]
                },
                options: {
                    cutout: 90,
                    animationEasing: "easeOutBounce",
                    animateRotate: true,
                    animateScale: false,
                    responsive: true,
                    maintainAspectRatio: true,
                    showScale: true,
                    plugins: {
                        legend: { display: false }
                    }
                },
                plugins: [{
                    afterDatasetUpdate: function (chart) {
                        const chartId = chart.canvas.id;
                        const legendId = `${chartId}-legend`;
                        const legendContainer = document.getElementById(legendId);
                        if (!legendContainer) return;

                        // Clear previous legend
                        legendContainer.innerHTML = '';

                        const ul = document.createElement('ul');
                        chart.data.labels.forEach((label, i) => {
                            ul.innerHTML += `
            <li>
              <span style="background-color: ${chart.data.datasets[0].backgroundColor[i]}"></span>
              ${label}
            </li>
          `;
                        });

                        legendContainer.appendChild(ul);
                    }
                }]
            });
        }


    }
    $scope.fval = "last_month";

    $scope.search_now = function () {
        $scope.fval = document.getElementById("filter_val").value;
        if (($scope.fval + "").localeCompare("custom") == 0) {
            if (document.getElementById("from") && document.getElementById("from").value.length > 0) {
                if (document.getElementById("to") && document.getElementById("to").value.length > 0) {
                    $scope.get_user_dt();
                }
            }
        }
        else {
            $scope.get_user_dt();
        }

    }

    $scope.set_val1 = function () {
        $scope.fval = document.getElementById("filter_val").value;
    }

    $scope.get_user_dt = function () {
        try {
            var fd = new FormData();
            fd.append("web_id", document.getElementById("web_id").value + "");
            if (document.getElementById("filter_val")) {
                $scope.fval = document.getElementById("filter_val").value;
                fd.append("filter_val", document.getElementById("filter_val").value + "");
                if ($scope.fval.localeCompare("custom") == 0) {
                    if (document.getElementById("from") && document.getElementById("from").value.length > 0) {
                        fd.append("from", document.getElementById("from").value + "");
                    }
                    if (document.getElementById("to") && document.getElementById("to").value.length > 0) {
                        fd.append("to", document.getElementById("to").value + "");
                    }
                }
            }

            $http.post(base_url + "ana_report/get_ana_report", fd, {
                withCredentials: true,
                headers: { 'Content-Type': undefined },
                transformRequest: angular.identity
            }).success(function (response) {
                // document.getElementById("myPreloader123").style.display = "none";
                // showMsg2($scope, response.type, response.success);

                if (response.status) {
                    $scope.report_dt = response.report_dt;
                    $scope.get_last_conv();

                    if ($scope.report_dt != null && $scope.report_dt != undefined) {
                        $scope.titles = [
                            { key: "Unique Visiters", value: $scope.report_dt.overview.unique_visitors + "" },
                            { key: "Total Visits", value: $scope.report_dt.overview.total_visits + "" },
                            { key: "Total Pageviews", value: $scope.report_dt.overview.total_pageviews + "" },
                            { key: "View Per Visits", value: $scope.report_dt.overview.views_per_visit + "" },
                            { key: "Bounce Rate", value: $scope.report_dt.overview.bounce_rate + "" },
                            { key: "Visit Duration", value: $scope.report_dt.overview.visit_duration + "" }
                        ];
                        $scope.sources = $scope.report_dt.sources;
                        $scope.tsources = $scope.sources.length;
                        $scope.sources1 = $scope.report_dt.sources1;
                        $scope.tpages = $scope.sources1.length;
                        $scope.devices = $scope.report_dt.devices;
                        $scope.countries = $scope.report_dt.countries;

                        $scope.setTopSourcesData();
                        $scope.setTopPagesData();




                        try {
                            $scope.initGrph();
                        } catch ($e) {
                            // alert($e + "");
                        }
                        try {
                            $scope.initGrph1();
                        } catch ($e) {
                            // alert($e + "");
                        }
                        try {
                            $scope.initGrph2();
                        } catch ($e) {
                            // alert($e + "");
                        }

                    }
                }
            });

            // document.getElementById("myPreloader123").style.display = "block";
        } catch ($e) {
            // alert($e + "");
        }
    }

    $scope.get_clr_country = function ($index) {
        if ($index % 2 == 0) {
            return "bg-info";
        }
        else if ($index % 3 == 0) {
            return "bg-danger";
        }
        else if ($index % 4 == 0) {
            return "bg-success";
        }
        else if ($index % 5 == 0) {
            return "bg-warning";
        }

        return "bg-primary";
    }

    $scope.get_clr_country1 = function ($index) {
        if ($index % 2 == 0) {
            return "text-info";
        }
        else if ($index % 3 == 0) {
            return "text-danger";
        }
        else if ($index % 4 == 0) {
            return "text-success";
        }
        else if ($index % 5 == 0) {
            return "text-warning";
        }

        return "text-primary";
    }

    $scope.get_bper = function (user) {
        if (user != null && user != undefined) {
            var tmp = parseInt(user.visitors);
            var total = 0;
            for (var x = 0; x < $scope.devices.length; x++) {
                total = total + parseInt($scope.devices[x].visitors);
            }

            return ((tmp / total) * 100);
        }
        return 0;
    }
    $scope.get_bper1 = function (user) {
        if (user != null && user != undefined) {
            var tmp = parseInt(user.visitors);
            var total = 0;
            for (var x = 0; x < $scope.sources.length; x++) {
                total = total + parseInt($scope.sources[x].visitors);
            }

            return ((tmp / total) * 100);
        }
        return 0;
    }
    $scope.get_bper2 = function (user) {
        if (user != null && user != undefined) {
            var tmp = parseInt(user.visitors);
            var total = 0;
            for (var x = 0; x < $scope.sources1.length; x++) {
                total = total + parseInt($scope.sources1[x].visitors);
            }

            return ((tmp / total) * 100);
        }
        return 0;
    }

    $scope.get_bper3 = function (user) {
        if (user != null && user != undefined) {
            var tmp = parseInt(user.visitors);
            var total = 0;
            for (var x = 0; x < $scope.countries.length; x++) {
                total = total + parseInt($scope.countries[x].visitors);
            }

            return ((tmp / total) * 100);
        }
        return 0;
    }

    $scope.get_user_dt1 = function () {
        try {
            var fd = new FormData();
            fd.append("web_id", document.getElementById("web_id").value + "");
            fd.append("user_id", document.getElementById("user_id").value + "");


            $http.post(base_url + "website/get_web_by_id", fd, {
                withCredentials: true,
                headers: { 'Content-Type': undefined },
                transformRequest: angular.identity
            }).success(function (response) {
                if (response.status) {
                    $scope.web_dt = response.web_dt;
                    $scope.user_dt = response.user_dt;
                }
            });

        } catch ($e) {
            // alert($e + "");
        }
    }
    $scope.get_user_dt2 = function () {
        try {
            var fd = new FormData();
            fd.append("page_no", "none");
            fd.append("web_user", document.getElementById("user_id").value);


            $http.post(base_url + "website/get_web_list", fd, {
                withCredentials: true,
                headers: { 'Content-Type': undefined },
                transformRequest: angular.identity
            }).success(function (response) {
                if (response.status) {
                    $scope.records = response.records;
                }
            });

        } catch ($e) {
            // alert($e + "");
        }
    }

    $scope.set_web = function () {
        document.getElementById("web_id").value = document.getElementById("my_web").value;
        $scope.get_user_dt();
        $scope.get_user_dt1();
    }


    $scope.getDur = function ($dateTimeString) {
        // Convert "YYYY-MM-DD HH:mm:ss" → "YYYY-MM-DDTHH:mm:ss" (ISO 8601)
        const isoString = $dateTimeString.replace(" ", "T");
        const inputDate = new Date(isoString);
        const currentDate = new Date();

        if (isNaN(inputDate)) {
            return "Invalid Date";
        }

        const diffInMs = currentDate - inputDate;

        const diffInSecs = Math.floor(diffInMs / 1000);
        const diffInMins = Math.floor(diffInSecs / 60);
        const diffInHours = Math.floor(diffInMins / 60);
        const diffInDays = Math.floor(diffInHours / 24);

        if (diffInSecs < 60) {
            return "Just now";   // ✅ special case
        } else if (diffInMins < 60) {
            return diffInMins + " Minutes";
        } else if (diffInHours < 24) {
            return diffInHours + " Hours";
        } else {
            return diffInDays + " Days";
        }
    };




    $scope.set_conv = function ($conv_dt) {
        $scope.conv_dt = $conv_dt;
        $scope.conv_id = $conv_dt.conv_id;
        $scope.get_msgs(0);
    }

    $scope.check_msg = function ($msg) {
        if ($msg.includes("<br>")) {
            return 1;
        }
        return 0;
    }

    $scope.check_chat = function ($msg) {
        if ($msg.msg_user1.localeCompare("Bot") == 0) {
            return "chat-message-right";
        }
        return "";
    }

    $scope.check_avail = function ($pno) {
        $pos = (parseInt($pno + "")) * 10;
        if ($pos < $scope.tconvs) {
            return "";
        }

        return "disabled";
    }

    $scope.get_convs = function ($page_no) {
        var fd = new FormData();
        fd.append("user_id", document.getElementById("user_id").value);
        $http.post(base_url + "chat/get_convs/" + $page_no, fd, {
            withCredentials: true,
            headers: { 'Content-Type': undefined },
            transformRequest: angular.identity
        }).success(function (response) {
            try {
                if (response.status) {
                    $scope.convs = response.records;
                    $scope.title12 = response.title;
                    $scope.tconvs = parseInt(response.title1 + "");
                    $scope.page_no = parseInt(response.page_no + "");
                    if ($scope.convs.length > 0 && ($scope.conv_dt == null || $scope.conv_dt == undefined)) {
                        $scope.conv_dt = $scope.convs[0];
                        $scope.conv_id = $scope.convs[0].conv_id;
                        $scope.get_msgs(0);
                    }
                }
                else {
                    $scope.convs = [];
                }
            } catch ($e) {
                // alert($e + "");
            }
        });
    }

    $scope.load_next = function () {
        $scope.page_no1++;
        $scope.get_msgs($scope.page_no1);
    }

    $scope.check_right = function ($msg) {
        if (($msg.msg_user + "").localeCompare($scope.ldata) == 0) {
            return "chat-message-right";
        }
        return "";
    }

    $scope.new_conv = function () {
        var fd = new FormData();
        fd.append("user_id", document.getElementById("user_id").value);
        fd.append("web_id", document.getElementById("web_id").value);

        $http.post(base_url + "chat/create_conv_now", fd, {
            withCredentials: true,
            headers: { 'Content-Type': undefined },
            transformRequest: angular.identity
        }).success(function (response) {
            if (response.status) {
                $scope.conv_dt = response.conv_dt;
                $scope.conv_id = $scope.conv_dt.conv_id;
                $scope.get_msgs(0);
                $scope.get_convs(0);
            }
        });

    }
    $scope.get_last_conv = function () {

        var fd = new FormData();
        fd.append("web_id", document.getElementById("web_id").value);
        fd.append("user_id", document.getElementById("user_id").value);
        $http.post(base_url + "chat/get_last_conv", fd, {
            withCredentials: true,
            headers: { 'Content-Type': undefined },
            transformRequest: angular.identity
        }).success(function (response) {
            if (response.status) {
                $scope.conv_dt = response.conv_dt;
                $scope.conv_id = $scope.conv_dt.conv_id;
                $scope.get_msgs(0);
                $scope.get_convs(0);
            }
        });
    }

    $scope.getCtype = function (msg_dt) {
        if ((msg_dt.msg_user1 + "").localeCompare("Bot") == 0) {
            return "outgoing";
        }
        return "incoming"
    }

    $scope.scrollChatToBottom = function () {
        try {
            var chatBox = document.getElementById("my_msg_45");
            if (chatBox) {
                chatBox.scrollTo({
                    top: chatBox.scrollHeight,
                    behavior: "smooth"
                });
            }
        } catch (e) {
            console.error("Scroll error:", e);
        }
    };


    $scope.get_sub_str = function ($txt, $size) {
        if ($txt != null && $txt != undefined && $txt.length > $size) {
            return $txt.substring(0, $size) + "..";
        }
        return "No Message Sent";
    }

    $scope.get_msgs = function ($page_no) {
        var fd = new FormData();
        fd.append("conv_id", $scope.conv_id);
        fd.append("user_id", document.getElementById("user_id").value);
        $http.post(base_url + "chat/get_msgs/" + $page_no, fd, {
            withCredentials: true,
            headers: { 'Content-Type': undefined },
            transformRequest: angular.identity
        }).success(function (response) {
            try {
                if (response.status) {
                    $scope.ldata = response.ldata;
                    $scope.page_no1 = parseInt(response.page_no + "");

                    if ($scope.page_no1 <= 0) {
                        $scope.msgs = response.records;
                        $scope.scrollChatToBottom();
                    }
                    else {
                        var tmp = $scope.msgs;
                        $scope.msgs = response.records;
                        $scope.msgs = $scope.msgs.concat(tmp);
                    }
                }
                else {
                    $scope.msgs = [];
                }
            } catch ($e) {
                // alert($e + "");
            }
        });
    }


    $scope.send_msg = function () {
        try {
            if (valField1($scope, document.getElementById('msg_box').value, "Enter Message")) {
                try {
                    var fd = new FormData();

                    fd.append("msg_txt", document.getElementById('msg_box').value);
                    fd.append("msg_conv", $scope.conv_id + "");
                    fd.append("user_id", document.getElementById("user_id").value);

                    $http.post(base_url + "chat/send_msg", fd, {
                        withCredentials: true,
                        headers: { 'Content-Type': undefined },
                        transformRequest: angular.identity
                    }).success(function (response) {
                        if (response.status) {
                            $scope.msg_dt = response.msg_dt;
                            new Audio(base_url + 'assets/send.mp3').play();
                            document.getElementById('msg_box').value = "";
                            $scope.scrollChatToBottom();
                            $scope.get_msgs(0);
                            if ($scope.msg_dt != null && $scope.msg_dt != undefined) {
                                $scope.getAiMsgNow($scope.msg_dt.msg_id);
                            }
                        }
                    });

                } catch ($e) {
                    // alert($e + "");
                }
            }
        } catch ($e) {
            // alert($e + "");
        }
    }

    $scope.getAiMsgNow = function ($mid) {
        try {
            var fd = new FormData();
            fd.append("msg_id", $mid + "");
            fd.append("analytics_data", JSON.stringify($scope.report_dt));
            // fd.append("user_id", document.getElementById("user_id").value);

            $http.post(base_url + "chat/get_ai_msg", fd, {
                withCredentials: true,
                headers: { 'Content-Type': undefined },
                transformRequest: angular.identity
            }).success(function (response) {
                if (response.status) {
                    $scope.scrollChatToBottom();
                    $scope.get_msgs(0);

                }
            });

        } catch ($e) {
            // alert($e + "");
        }
    }



    setInterval(() => {
        $scope.get_msgs(0);
        $scope.get_convs(0);
    }, 5000);

});
