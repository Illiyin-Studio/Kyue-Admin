<<<<<<< HEAD
"use strict";!function(){let o,e,t,r,s;o=config.colors.white,e=config.colors.headingColor,t=config.colors.axisColor,s=config.colors.borderColor;const i=document.querySelector("#totalRevenueChart"),a={series:[{name:"Booked",data:[20,60,45,25,30,45,40]}],chart:{height:300,stacked:!0,type:"bar",toolbar:{show:!1}},plotOptions:{bar:{horizontal:!1,columnWidth:"33%",borderRadius:12,startingShape:"rounded",endingShape:"rounded",colors:{ranges:[{from:0,to:1e4,color:"#4cc4ff"},{from:51,to:1e4,color:"#4cc4ff"}]}}},colors:[config.colors.primary,config.colors.info],dataLabels:{enabled:!0},stroke:{curve:"smooth",width:6,lineCap:"round",colors:[o]},legend:{show:!0,horizontalAlign:"left",position:"top",markers:{height:8,width:8,radius:12,offsetX:-3},labels:{colors:t},itemMargin:{horizontal:10}},grid:{borderColor:s,padding:{top:0,bottom:-8,left:20,right:20}},xaxis:{categories:["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],labels:{style:{fontSize:"12px",colors:t}},axisTicks:{show:!1},axisBorder:{show:!1}},responsive:[{breakpoint:1700,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"40%"}}}},{breakpoint:1580,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"35%"}}}},{breakpoint:1440,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"42%"}}}},{breakpoint:1300,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"48%"}}}},{breakpoint:1200,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"40%"}}}},{breakpoint:1040,options:{plotOptions:{bar:{borderRadius:11,columnWidth:"48%"}}}},{breakpoint:991,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"30%"}}}},{breakpoint:840,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"35%"}}}},{breakpoint:768,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"28%"}}}},{breakpoint:640,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"32%"}}}},{breakpoint:576,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"37%"}}}},{breakpoint:480,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"45%"}}}},{breakpoint:420,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"52%"}}}},{breakpoint:380,options:{plotOptions:{bar:{borderRadius:10,columnWidth:"60%"}}}}],states:{hover:{filter:{type:"none"}},active:{filter:{type:"none"}}}};if(void 0!==typeof i&&null!==i){new ApexCharts(i,a).render()}const n=document.querySelector("#profileReportChart"),l={chart:{height:80,type:"line",toolbar:{show:!1},dropShadow:{enabled:!0,top:10,left:5,blur:3,color:config.colors.warning,opacity:.15},sparkline:{enabled:!0}},grid:{show:!1,padding:{right:8}},colors:[config.colors.warning],dataLabels:{enabled:!1},stroke:{width:5,curve:"smooth"},series:[{data:[110,270,145,245,205,285]}],xaxis:{show:!1,lines:{show:!1},labels:{show:!1},axisBorder:{show:!1}},yaxis:{show:!1}};if(void 0!==typeof n&&null!==n){new ApexCharts(n,l).render()}const d=document.querySelector("#orderStatisticsChart"),c={chart:{height:165,width:130,type:"donut"},labels:["Electronic","Sports","Decor","Fashion"],series:[85,15,50,50],colors:[config.colors.primary,config.colors.secondary,config.colors.info,config.colors.success],stroke:{width:5,colors:o},dataLabels:{enabled:!1,formatter:function(o,e){return parseInt(o)+"%"}},legend:{show:!1},grid:{padding:{top:0,bottom:0,right:15}},plotOptions:{pie:{donut:{size:"75%",labels:{show:!0,value:{fontSize:"1.5rem",fontFamily:"Public Sans",color:e,offsetY:-15,formatter:function(o){return parseInt(o)+"%"}},name:{offsetY:20,fontFamily:"Public Sans"},total:{show:!0,fontSize:"0.8125rem",color:t,label:"Weekly",formatter:function(o){return"38%"}}}}}}};if(void 0!==typeof d&&null!==d){new ApexCharts(d,c).render()}const p=document.querySelector("#incomeChart"),h={series:[{name:"Total Revenue",data:[24,21,30,22,42,26,35]}],chart:{height:215,parentHeightOffset:0,parentWidthOffset:0,toolbar:{show:!1},type:"area"},dataLabels:{enabled:!1},stroke:{width:2,curve:"smooth",colors:["#66c1ee"]},legend:{show:!1},markers:{size:6,colors:"transparent",strokeColors:"transparent",strokeWidth:4,discrete:[{fillColor:config.colors.white,seriesIndex:0,dataPointIndex:7,strokeColor:config.colors.primary,strokeWidth:2,size:6,radius:8}],hover:{size:7}},colors:[config.colors.primary],fill:{type:"gradient",gradient:{shade:r,shadeIntensity:.6,opacityFrom:.5,opacityTo:.25,stops:[0,95,100]},colors:["#66c1ee"]},grid:{borderColor:s,strokeDashArray:3,padding:{top:-20,bottom:-8,left:-10,right:8}},xaxis:{categories:["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],axisBorder:{show:!0},axisTicks:{show:!0},labels:{show:!0,style:{fontSize:"10px",colors:t}}},yaxis:{labels:{style:{colors:"#000000",fontSize:"12px"},show:!0},min:10,max:50,tickAmount:4}};if(void 0!==typeof p&&null!==p){new ApexCharts(p,h).render()}const u=document.querySelector("#userChart"),f={series:[{name:"Total Revenue",data:[50,51,70,82,42,26,25]}],chart:{height:215,parentHeightOffset:0,parentWidthOffset:0,toolbar:{show:!1},type:"area"},dataLabels:{enabled:!1},stroke:{width:2,curve:"smooth",colors:["#66c1ee"]},legend:{show:!1},markers:{size:6,colors:"transparent",strokeColors:"transparent",strokeWidth:4,discrete:[{fillColor:config.colors.white,seriesIndex:0,dataPointIndex:7,strokeColor:config.colors.primary,strokeWidth:2,size:6,radius:8}],hover:{size:7}},colors:[config.colors.primary],fill:{type:"gradient",gradient:{shade:r,shadeIntensity:.6,opacityFrom:.5,opacityTo:.25,stops:[0,95,100]},colors:["#66c1ee"]},grid:{borderColor:s,strokeDashArray:3,padding:{top:-20,bottom:-8,left:-10,right:8}},xaxis:{categories:["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],axisBorder:{show:!0},axisTicks:{show:!0},labels:{show:!0,style:{fontSize:"10px",colors:t}}},yaxis:{labels:{style:{colors:"#000000",fontSize:"12px"},show:!0},min:10,max:100,tickAmount:4}};if(void 0!==typeof u&&null!==u){new ApexCharts(u,f).render()}const y=document.querySelector("#expensesOfWeek");if(void 0!==typeof y&&null!==y){new ApexCharts(y,{series:[65],chart:{width:60,height:60,type:"radialBar"},plotOptions:{radialBar:{startAngle:0,endAngle:360,strokeWidth:"8",hollow:{margin:2,size:"45%"},track:{strokeWidth:"50%",background:"#66c1ee4d"},dataLabels:{show:!0,name:{show:!1},value:{formatter:function(o){return"$"+parseInt(o)},offsetY:5,color:"#697a8d",fontSize:"13px",show:!0}}}},fill:{type:"solid",colors:"#66c1ee"},stroke:{lineCap:"round"},grid:{padding:{top:-10,bottom:-15,left:-10,right:-10}},states:{hover:{filter:{type:"none"}},active:{filter:{type:"none"}}}}).render()}const b=document.querySelector("#increaseOfWeek"),g={series:[{name:"Total Withdraw",data:[24,21,30,22,42,26,35]}],chart:{height:215,parentHeightOffset:0,parentWidthOffset:0,toolbar:{show:!1},type:"area"},dataLabels:{enabled:!1},stroke:{width:2,curve:"smooth",colors:["#66c1ee"]},legend:{show:!1},markers:{size:6,colors:"transparent",strokeColors:"transparent",strokeWidth:4,discrete:[{fillColor:config.colors.white,seriesIndex:0,dataPointIndex:7,strokeColor:config.colors.primary,strokeWidth:2,size:6,radius:8}],hover:{size:7}},colors:[config.colors.primary],fill:{type:"gradient",gradient:{shade:r,shadeIntensity:.6,opacityFrom:.5,opacityTo:.25,stops:[0,95,100]},colors:["#66c1ee"]},grid:{borderColor:s,strokeDashArray:3,padding:{top:-20,bottom:-8,left:-10,right:8}},xaxis:{categories:["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],axisBorder:{show:!0},axisTicks:{show:!0},labels:{show:!0,style:{fontSize:"10px",colors:t}}},yaxis:{labels:{style:{colors:"#000000",fontSize:"12px"},show:!0},min:10,max:50,tickAmount:4}};if(void 0!==typeof b&&null!==b){new ApexCharts(b,g).render()}}();
=======
/**
 * Dashboard Analytics
 */

"use strict";

(function () {
  let cardColor, headingColor, axisColor, shadeColor, borderColor;

  cardColor = config.colors.white;
  headingColor = config.colors.headingColor;
  axisColor = config.colors.axisColor;
  borderColor = config.colors.borderColor;

  // Total Revenue Report Chart - Bar Chart
  // --------------------------------------------------------------------
  const totalRevenueChartEl = document.querySelector("#totalRevenueChart"),
    totalRevenueChartOptions = {
      series: [
        {
          name: "Booked",
          data: [20, 60, 45, 25, 30, 45, 40, 50, 48, 32, 28, 63],
        },
      ],
      chart: {
        height: 300,
        stacked: true,
        type: "bar",
        toolbar: { show: false },
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "33%",
          borderRadius: 12,
          startingShape: "rounded",
          endingShape: "rounded",
          colors: {
            ranges: [
              {
                from: 0,
                to: 10000,
                color: "#4cc4ff", // Ganti dengan warna yang diinginkan
              },
              {
                from: 51,
                to: 10000,
                color: "#4cc4ff", // Ganti dengan warna yang diinginkan
              },
            ],
          },
        },
      },
      colors: [config.colors.primary, config.colors.info],
      dataLabels: {
        enabled: true,
      },
      stroke: {
        curve: "smooth",
        width: 6,
        lineCap: "round",
        colors: [cardColor],
      },
      legend: {
        show: true,
        horizontalAlign: "left",
        position: "top",
        markers: {
          height: 8,
          width: 8,
          radius: 12,
          offsetX: -3,
        },
        labels: {
          colors: axisColor,
        },
        itemMargin: {
          horizontal: 10,
        },
      },
      grid: {
        borderColor: borderColor,
        padding: {
          top: 0,
          bottom: -8,
          left: 20,
          right: 20,
        },
      },
      xaxis: {
        categories: [
          "January",
          "February",
          "March",
          "April",
          "May",
          "June",
          "July",
          "August",
          "September",
          "October",
          "November",
          "December",
        ],
        labels: {
          style: {
            fontSize: "12px",
            colors: axisColor,
          },
        },
        axisTicks: {
          show: false,
        },
        axisBorder: {
          show: false,
        },
      },
      responsive: [
        {
          breakpoint: 1700,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "40%",
              },
            },
          },
        },
        {
          breakpoint: 1580,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "35%",
              },
            },
          },
        },
        {
          breakpoint: 1440,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "42%",
              },
            },
          },
        },
        {
          breakpoint: 1300,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "48%",
              },
            },
          },
        },
        {
          breakpoint: 1200,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "40%",
              },
            },
          },
        },
        {
          breakpoint: 1040,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 11,
                columnWidth: "48%",
              },
            },
          },
        },
        {
          breakpoint: 991,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "30%",
              },
            },
          },
        },
        {
          breakpoint: 840,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "35%",
              },
            },
          },
        },
        {
          breakpoint: 768,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "28%",
              },
            },
          },
        },
        {
          breakpoint: 640,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "32%",
              },
            },
          },
        },
        {
          breakpoint: 576,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "37%",
              },
            },
          },
        },
        {
          breakpoint: 480,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "45%",
              },
            },
          },
        },
        {
          breakpoint: 420,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "52%",
              },
            },
          },
        },
        {
          breakpoint: 380,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: "60%",
              },
            },
          },
        },
      ],
      states: {
        hover: {
          filter: {
            type: "none",
          },
        },
        active: {
          filter: {
            type: "none",
          },
        },
      },
    };
  const totalRevenueChart = new ApexCharts(
    totalRevenueChartEl,
    totalRevenueChartOptions
  );
  if (
    typeof totalRevenueChartEl !== undefined &&
    totalRevenueChartEl !== null
  ) {
    totalRevenueChart.render();
  }

  // // Growth Chart - Radial Bar Chart
  // // --------------------------------------------------------------------
  // const growthChartEl = document.querySelector('#growthChart'),
  //   growthChartOptions = {
  //     series: [78],
  //     labels: ['Growth'],
  //     chart: {
  //       height: 240,
  //       type: 'radialBar'
  //     },
  //     plotOptions: {
  //       radialBar: {
  //         size: 150,
  //         offsetY: 10,
  //         startAngle: -150,
  //         endAngle: 150,
  //         hollow: {
  //           size: '55%'
  //         },
  //         track: {
  //           background: cardColor,
  //           strokeWidth: '100%'
  //         },
  //         dataLabels: {
  //           name: {
  //             offsetY: 15,
  //             color: headingColor,
  //             fontSize: '15px',
  //             fontWeight: '600',
  //             fontFamily: 'Public Sans'
  //           },
  //           value: {
  //             offsetY: -25,
  //             color: headingColor,
  //             fontSize: '22px',
  //             fontWeight: '500',
  //             fontFamily: 'Public Sans'
  //           }
  //         }
  //       }
  //     },
  //     colors: [config.colors.primary],
  //     fill: {
  //       type: 'gradient',
  //       gradient: {
  //         shade: 'dark',
  //         shadeIntensity: 0.5,
  //         gradientToColors: [config.colors.primary],
  //         inverseColors: true,
  //         opacityFrom: 1,
  //         opacityTo: 0.6,
  //         stops: [30, 70, 100]
  //       }
  //     },
  //     stroke: {
  //       dashArray: 5
  //     },

  //     grid: {
  //       padding: {
  //         top: -35,
  //         bottom: -10
  //       }
  //     },
  //     yaxis: {
  //   title: {
  //     text: 'Values' // Label untuk sumbu Y
  //   }
  // },
  //     states: {
  //       hover: {
  //         filter: {
  //           type: 'none'
  //         }
  //       },
  //       active: {
  //         filter: {
  //           type: 'none'
  //         }
  //       }
  //     }
  //   };
  // if (typeof growthChartEl !== undefined && growthChartEl !== null) {
  //   const growthChart = new ApexCharts(growthChartEl, growthChartOptions);
  //   growthChart.render();
  // }

  // Profit Report Line Chart
  // --------------------------------------------------------------------
  const profileReportChartEl = document.querySelector("#profileReportChart"),
    profileReportChartConfig = {
      chart: {
        height: 80,
        // width: 175,
        type: "line",
        toolbar: {
          show: false,
        },
        dropShadow: {
          enabled: true,
          top: 10,
          left: 5,
          blur: 3,
          color: config.colors.warning,
          opacity: 0.15,
        },
        sparkline: {
          enabled: true,
        },
      },
      grid: {
        show: false,
        padding: {
          right: 8,
        },
      },
      colors: [config.colors.warning],
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 5,
        curve: "smooth",
      },
      series: [
        {
          data: [110, 270, 145, 245, 205, 285],
        },
      ],
      xaxis: {
        show: false,
        lines: {
          show: false,
        },
        labels: {
          show: false,
        },
        axisBorder: {
          show: false,
        },
      },
      yaxis: {
        show: false,
      },
    };
  if (
    typeof profileReportChartEl !== undefined &&
    profileReportChartEl !== null
  ) {
    const profileReportChart = new ApexCharts(
      profileReportChartEl,
      profileReportChartConfig
    );
    profileReportChart.render();
  }

  // Order Statistics Chart
  // --------------------------------------------------------------------
  const chartOrderStatistics = document.querySelector("#orderStatisticsChart"),
    orderChartConfig = {
      chart: {
        height: 165,
        width: 130,
        type: "donut",
      },
      labels: ["Electronic", "Sports", "Decor", "Fashion"],
      series: [85, 15, 50, 50],
      colors: [
        config.colors.primary,
        config.colors.secondary,
        config.colors.info,
        config.colors.success,
      ],
      stroke: {
        width: 5,
        colors: cardColor,
      },
      dataLabels: {
        enabled: false,
        formatter: function (val, opt) {
          return parseInt(val) + "%";
        },
      },
      legend: {
        show: false,
      },
      grid: {
        padding: {
          top: 0,
          bottom: 0,
          right: 15,
        },
      },
      plotOptions: {
        pie: {
          donut: {
            size: "75%",
            labels: {
              show: true,
              value: {
                fontSize: "1.5rem",
                fontFamily: "Public Sans",
                color: headingColor,
                offsetY: -15,
                formatter: function (val) {
                  return parseInt(val) + "%";
                },
              },
              name: {
                offsetY: 20,
                fontFamily: "Public Sans",
              },
              total: {
                show: true,
                fontSize: "0.8125rem",
                color: axisColor,
                label: "Weekly",
                formatter: function (w) {
                  return "38%";
                },
              },
            },
          },
        },
      },
    };
  if (
    typeof chartOrderStatistics !== undefined &&
    chartOrderStatistics !== null
  ) {
    const statisticsChart = new ApexCharts(
      chartOrderStatistics,
      orderChartConfig
    );
    statisticsChart.render();
  }

  // Income Chart - Area chart
  // --------------------------------------------------------------------
  const incomeChartEl = document.querySelector("#incomeChart"),
    incomeChartConfig = {
      series: [
        {
          name: "Total Revenue",
          data: [24, 21, 30, 22, 42, 26, 35],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 10,
        max: 50,
        tickAmount: 4,
      },
    };
  if (typeof incomeChartEl !== undefined && incomeChartEl !== null) {
    const incomeChart = new ApexCharts(incomeChartEl, incomeChartConfig);
    incomeChart.render();
  }

  // User Chart Registered - Area chart
  // --------------------------------------------------------------------
  const userChartEl = document.querySelector("#userChart"),
    userChartConfig = {
      series: [
        {
          name: "Total Revenue",
          data: [50, 51, 70, 82, 42, 26, 25],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"],
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 10,
        max: 100,
        tickAmount: 4,
      },
    };
  if (typeof userChartEl !== undefined && userChartEl !== null) {
    const incomeChart = new ApexCharts(userChartEl, userChartConfig);
    incomeChart.render();
  }

  // Expenses Mini Chart - Radial Chart
  // --------------------------------------------------------------------
  const weeklyExpensesEl = document.querySelector("#expensesOfWeek"),
    weeklyExpensesConfig = {
      series: [65],
      chart: {
        width: 60,
        height: 60,
        type: "radialBar",
      },
      plotOptions: {
        radialBar: {
          startAngle: 0,
          endAngle: 360,
          strokeWidth: "8",
          hollow: {
            margin: 2,
            size: "45%",
          },
          track: {
            strokeWidth: "50%",
            background: "#66c1ee4d",
          },
          dataLabels: {
            show: true,
            name: {
              show: false,
            },
            value: {
              formatter: function (val) {
                return "$" + parseInt(val);
              },
              offsetY: 5,
              color: "#697a8d",
              fontSize: "13px",
              show: true,
            },
          },
        },
      },
      fill: {
        type: "solid",
        colors: "#66c1ee",
      },
      stroke: {
        lineCap: "round",
      },
      grid: {
        padding: {
          top: -10,
          bottom: -15,
          left: -10,
          right: -10,
        },
      },
      states: {
        hover: {
          filter: {
            type: "none",
          },
        },
        active: {
          filter: {
            type: "none",
          },
        },
      },
    };
  if (typeof weeklyExpensesEl !== undefined && weeklyExpensesEl !== null) {
    const weeklyExpenses = new ApexCharts(
      weeklyExpensesEl,
      weeklyExpensesConfig
    );
    weeklyExpenses.render();
  }

  // Increase Mini Chart - Radial Chart
  // --------------------------------------------------------------------
  const increaseOfWeekEl = document.querySelector("#increaseOfWeek"),
    increaseOfWeekConfig = {
      series: [
        {
          name: "Total Withdraw",
          data: [24, 21, 30, 22, 42, 26, 35],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 10,
        max: 50,
        tickAmount: 4,
      },
    };
  if (typeof increaseOfWeekEl !== undefined && increaseOfWeekEl !== null) {
    const increaseOfWeek = new ApexCharts(
      increaseOfWeekEl,
      increaseOfWeekConfig
    );
    increaseOfWeek.render();
  }
})();
>>>>>>> dev
