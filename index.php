<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- ======================================== -->
    <!-- METADADOS E CONFIGURAÇÕES DA PÁGINA -->
    <!-- ======================================== -->
    
    <!-- Codificação de caracteres UTF-8 para suporte completo ao português -->
    <meta charset="UTF-8">
    
    <!-- Configuração responsiva para dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Content Security Policy para permitir scripts inline e CDNs -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com;">
    
    <!-- Título da página exibido na aba do navegador -->
    <title>MEV - Vale Manganês</title>
    
    <!-- ======================================== -->
    <!-- BIBLIOTECAS EXTERNAS -->
    <!-- ======================================== -->
    
    <!-- ApexCharts - Biblioteca JavaScript para criação de gráficos interativos -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <!-- Font Awesome - Biblioteca de ícones vetoriais -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- ======================================== -->
    <!-- ESTILOS CSS - DESIGN E LAYOUT -->
    <!-- ======================================== -->
    <style>
        /* ======================================== */
        /* RESET CSS - PADRÃO PARA TODOS OS ELEMENTOS */
        /* ======================================== */
        
        /* Remove margens e padding padrão de todos os elementos */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Configuração base do corpo da página */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #374151;
        }

        /* Container principal do dashboard com sombra */
        .dashboard-container {
            background-color: white;
            min-height: 100vh;
            box-shadow: 0 10px 30px -8px rgba(0, 0, 0, 0.15), 0 4px 15px -3px rgba(0, 0, 0, 0.1);
        }

        /* ======================================== */
        /* HEADER - CABEÇALHO PRINCIPAL */
        /* ======================================== */
        
        /* Estilo do cabeçalho */
        .header {
            background: white;
            color: #374151;
            padding: 12px 20px;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        /* Seção superior do header com logo e título */
        .top-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        /* Seção do logo com botão de voltar */
        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Botão de voltar estilizado */
        .back-button {
            background: none;
            border: none;
            color: #374151;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background-color 0.2s;
            font-size: 14px;
        }

        .back-button:hover {
            background-color: #f3f4f6;
        }

        /* Container do logo da VALE */
        .vale-logo {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vale-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Seção central com título */
        .title-section {
            text-align: center;
            flex: 1;
        }

        /* Título principal */
        .main-title {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
            color: #374151;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        /* Subtítulo */
        .subtitle {
            font-size: 11px;
            margin: 5px 0 0 0;
            color: #6b7280;
            font-style: normal;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-weight: 400;
        }

        /* ======================================== */
        /* FILTROS - SEÇÃO DE FILTROS HORIZONTAIS */
        /* ======================================== */
        
        /* Container dos filtros organizados horizontalmente */
        .filters-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        /* Grupo individual de filtro */
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 120px;
        }

        /* Label dos filtros */
        .filter-label {
            font-size: 10px;
            color: #6b7280;
            font-weight: 500;
            text-transform: none;
            letter-spacing: 0.2px;
        }

        /* Select dos filtros */
        .filter-select {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .filter-select:hover {
            border-color: #9ca3af;
        }

        .filter-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Container dos campos de data */
        .date-inputs {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* Campo de data */
        .date-field {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .date-field:hover {
            border-color: #9ca3af;
        }

        .date-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Botão de filtros */
        .filters-button {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
            font-size: 11px;
            font-weight: 500;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .filters-button:hover {
            background: #e5e7eb;
            border-color: #9ca3af;
        }

        /* ======================================== */
        /* BANNER DE AVISO */
        /* ======================================== */
        
        /* Banner de aviso sobre agendamento */
        .notice-banner {
            background-color: #0d9488;
            color: #ffffff;
            text-align: center;
            padding: 10px 12px;
            border-radius: 4px;
            margin: 5px 0 0 0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ======================================== */
        /* CONTEÚDO PRINCIPAL */
        /* ======================================== */
        
        /* Container do conteúdo principal */
        .main-content {
            padding: 15px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ======================================== */
        /* SEÇÃO DE KPIs */
        /* ======================================== */
        
        /* Container dos KPIs */
        .kpis-section {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            justify-content: flex-end;
        }

        /* Card individual de KPI */
        .kpi-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px 18px;
            box-shadow: 0 6px 20px -4px rgba(0, 0, 0, 0.12), 0 3px 8px -2px rgba(0, 0, 0, 0.08);
            min-width: 120px;
            text-align: center;
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }

        .kpi-card:hover {
            box-shadow: 0 8px 25px -6px rgba(0, 0, 0, 0.18), 0 4px 12px -3px rgba(0, 0, 0, 0.12);
            transform: translateY(-1px);
        }

        /* Valor do KPI */
        .kpi-value {
            font-size: 22px;
            font-weight: 600;
            color: #0d9488;
            margin-bottom: 4px;
        }

        /* Label do KPI */
        .kpi-label {
            font-size: 11px;
            color: #6b7280;
            font-weight: 400;
        }

        /* ======================================== */
        /* SEÇÃO DE GRÁFICOS - LAYOUT 2x2 */
        /* ======================================== */
        
        /* Container dos gráficos superiores (2 colunas) */
        .charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        /* Card combinada com dois gráficos lado a lado */
        .combined-charts {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.15), 0 4px 10px -3px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }

        .combined-charts:hover {
            box-shadow: 0 12px 35px -8px rgba(0, 0, 0, 0.2), 0 6px 15px -4px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        /* Grid interno da card combinada */
        .combined-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Container individual de gráfico */
        .chart-container {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.15), 0 4px 10px -3px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }

        .chart-container:hover {
            box-shadow: 0 12px 35px -8px rgba(0, 0, 0, 0.2), 0 6px 15px -4px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        /* Título dos gráficos */
        .chart-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1f2937;
            text-align: center;
            letter-spacing: 0.3px;
        }

        /* Container dos gráficos inferiores (2 colunas) */
        .bottom-charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        /* ======================================== */
        /* DESIGN RESPONSIVO */
        /* ======================================== */
        
        /* Breakpoint para telas médias */
        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .combined-grid {
                grid-template-columns: 1fr;
            }
            
            .bottom-charts-section {
                grid-template-columns: 1fr;
            }
            
            .filters-row {
                gap: 15px;
            }
        }

        /* Breakpoint para dispositivos móveis */
        @media (max-width: 768px) {
            .filters-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                min-width: auto;
            }
            
            .kpis-section {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <!-- ======================================== -->
    <!-- CONTAINER PRINCIPAL DO DASHBOARD -->
    <!-- ======================================== -->
    <div class="dashboard-container">
        <!-- ======================================== -->
        <!-- HEADER - CABEÇALHO PRINCIPAL -->
        <!-- ======================================== -->
        <div class="header">
            <!-- Seção superior com logo e título -->
            <div class="top-section">
                <div class="logo-section">
                    <!-- Botão de voltar -->
                    <button class="back-button">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <!-- Logo da VALE -->
                    <div class="vale-logo">
                        <img src="teste logo.png" alt="Logo VALE">
                    </div>
                </div>
                
                <!-- Título central -->
                <div class="title-section">
                    <h1 class="main-title">MEV - Vale Manganês</h1>
                    <p class="subtitle">Relatório para mobilização do MEV somente pelo Forms</p>
                </div>
            </div>
            
            <!-- ======================================== -->
            <!-- SEÇÃO DE FILTROS - ORGANIZADOS HORIZONTALMENTE -->
            <!-- ======================================== -->
            <div class="filters-row">
                <!-- Filtro: Tipo de Equipamento -->
                <div class="filter-group">
                    <label class="filter-label">Tipo Equipamento</label>
                    <select class="filter-select">
                        <option>Todos</option>
                        <option>Veículo Leve</option>
                        <option>Perfuratriz</option>
                        <option>Poliguindaste</option>
                        <option>Veículo leve Utilitário</option>
                    </select>
                </div>
                
                <!-- Filtro: Empresa -->
                <div class="filter-group">
                    <label class="filter-label">Empresa</label>
                    <select class="filter-select">
                        <option>Todos</option>
                        <option>Damasco Penna</option>
                        <option>Essencis</option>
                        <option>MDGEO</option>
                        <option>WSP</option>
                    </select>
                </div>
                
                <!-- Filtro: Data de Inspeção -->
                <div class="filter-group">
                    <label class="filter-label">Data Inspeção</label>
                    <div class="date-inputs">
                        <input type="date" class="date-field" value="2025-06-01">
                        <input type="date" class="date-field" value="2025-07-23">
                    </div>
                </div>
                
                <!-- Filtro: Status -->
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select class="filter-select">
                        <option>Todos</option>
                        <option>Aprovado</option>
                        <option>Reprovado</option>
                    </select>
                </div>
                
                <!-- Filtro: TAG do Equipamento -->
                <div class="filter-group">
                    <label class="filter-label">TAG do Equipamento</label>
                    <select class="filter-select">
                        <option>Todos</option>
                    </select>
                </div>
                
                <!-- Filtro: Inspetor -->
                <div class="filter-group">
                    <label class="filter-label">Inspetor</label>
                    <select class="filter-select">
                        <option>Todos</option>
                    </select>
                </div>
                
                <!-- Botão de aplicar filtros -->
                <div class="filter-group">
                    <label class="filter-label">&nbsp;</label>
                    <button class="filters-button">
                        <i class="fas fa-filter"></i>
                        Filtros
                    </button>
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- BANNER DE AVISO -->
        <!-- ======================================== -->
        <div class="notice-banner">Agendamento para mobilização do MEV somente pelo Forms</div>
        
        <!-- ======================================== -->
        <!-- CONTEÚDO PRINCIPAL - GRÁFICOS E KPIs -->
        <!-- ======================================== -->
        <div class="main-content">
            <!-- ======================================== -->
            <!-- SEÇÃO DE KPIs -->
            <!-- ======================================== -->
            <div class="kpis-section">
                <!-- KPI: Total de Inspeções -->
                <div class="kpi-card">
                    <div class="kpi-value">5</div>
                    <div class="kpi-label">Total de Inspeções</div>
                </div>
                <!-- KPI: Inspeções Reprovadas -->
                <div class="kpi-card">
                    <div class="kpi-value">--</div>
                    <div class="kpi-label">Inspeções Reprovadas</div>
                </div>
                <!-- KPI: Inspeções Aprovadas -->
                <div class="kpi-card">
                    <div class="kpi-value">5</div>
                    <div class="kpi-label">Inspeções Aprovadas</div>
                </div>
            </div>

            <!-- ======================================== -->
            <!-- SEÇÃO DE GRÁFICOS SUPERIORES - 2x2 LAYOUT -->
            <!-- ======================================== -->
            <div class="charts-section">
                <!-- Gráfico 1: Inspeções por Empresa (Esquerda Superior) -->
                <div class="chart-container">
                    <h3 class="chart-title">Inspeções por Empresa</h3>
                    <div id="chart1"></div>
                </div>

                <!-- Card Combinada: Inspeções por Mês + Tipo de Inspeção (Direita Superior) -->
                <div class="combined-charts">
                    <div class="combined-grid">
                        <!-- Gráfico 2: Inspeções por Mês (Esquerda da card combinada) -->
                        <div>
                            <h3 class="chart-title">Inspeções por Mês</h3>
                            <div id="chart2"></div>
                        </div>
                        <!-- Gráfico 3: Tipo de Inspeção (Direita da card combinada) -->
                        <div>
                            <h3 class="chart-title">Tipo de Inspeção</h3>
                            <div id="chart3"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================== -->
            <!-- SEÇÃO DE GRÁFICOS INFERIORES - 2x2 LAYOUT -->
            <!-- ======================================== -->
            <div class="bottom-charts-section">
                <!-- Gráfico 4: Tipo de Mobilização (Esquerda Inferior) -->
                <div class="chart-container">
                    <h3 class="chart-title">Tipo de Mobilização</h3>
                    <div id="chart4"></div>
                </div>

                <!-- Gráfico 5: Equipamento Mobilizado por Empresa (Direita Inferior) -->
                <div class="chart-container">
                    <h3 class="chart-title">Equipamento Mobilizado por Empresa</h3>
                    <div id="chart5"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================== -->
    <!-- JAVASCRIPT - FUNCIONALIDADES E GRÁFICOS -->
    <!-- ======================================== -->
    <script>
        /* ======================================== */
        /* CONFIGURAÇÃO DOS GRÁFICOS APEXCHARTS */
        /* ======================================== */
        
        /* Gráfico 1: Inspeções por Empresa (Gráfico de Barras Horizontais) */
        const optionsChart1 = {
            series: [{
                data: [2, 1, 1, 1] // Dados: Damasco Penna(2), Essencis(1), MDGEO(1), WSP(1)
            }],
            chart: {
                type: 'bar',
                height: 200,
                toolbar: {
                    show: false // Remove barra de ferramentas
                },
                background: 'transparent'
            },
            colors: ['#0d9488'], // Cor teal para as barras
            plotOptions: {
                bar: {
                    horizontal: true, // Barras horizontais
                    dataLabels: {
                        position: 'top',
                    },
                    borderRadius: 4,
                    columnWidth: '60%'
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val; // Mostra o valor da barra
                },
                style: {
                    fontSize: '12px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                },
                offsetY: -5
            },
            xaxis: {
                categories: ['Damasco Penna', 'Essencis', 'MDGEO', 'WSP'], // Nomes das empresas
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: ['#374151']
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: ['#374151']
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " inspeções";
                    }
                },
                style: {
                    fontSize: '12px'
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 3
            }
        };

        /* Gráfico 2: Inspeções por Mês (Gráfico de Barras Verticais) */
        const optionsChart2 = {
            series: [{
                name: 'Inspeções',
                data: [2, 3] // Dados: 01 de jun(2), 29 de jun(3)
            }],
            chart: {
                type: 'bar',
                height: 200,
                toolbar: {
                    show: false
                },
                background: 'transparent'
            },
            colors: ['#9bd6cf'], // Cor teal claro para preenchimento
            plotOptions: {
                bar: {
                    horizontal: false, // Barras verticais
                    dataLabels: {
                        position: 'top',
                    },
                    borderRadius: 4,
                    columnWidth: '50%'
                }
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['#0d9488'], // Contorno teal escuro
                dashArray: 6 // Linha tracejada
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val;
                },
                style: {
                    fontSize: '12px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                },
                offsetY: -5
            },
            xaxis: {
                categories: ['01 de jun', '29 de jun'], // Datas dos meses
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: ['#374151']
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: ['#374151']
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " inspeções";
                    }
                },
                style: {
                    fontSize: '12px'
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 3
            }
        };

        /* Gráfico 3: Tipo de Inspeção (Gráfico Donut) */
        const optionsChart3 = {
            series: [4, 1], // Dados: Nova(4), Renovação(1)
            chart: {
                type: 'donut',
                height: 200,
                background: 'transparent'
            },
            colors: ['#0d9488', '#d97706'], // Cores: teal e laranja
            labels: ['Nova', 'Renovação'], // Labels dos segmentos
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%', // Tamanho do buraco central
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '12px',
                                fontWeight: 600,
                                color: '#374151'
                            },
                            value: {
                                show: true,
                                fontSize: '14px',
                                fontWeight: 'bold',
                                color: '#374151'
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    // Verifica se opts.series existe para evitar erros
                    if (opts && opts.series && Array.isArray(opts.series)) {
                        const total = opts.series.reduce((a, b) => a + b, 0);
                        const percentage = ((val / total) * 100).toFixed(0);
                        return `${val} (${percentage}%)`;
                    }
                    return val;
                },
                style: {
                    fontSize: '11px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                }
            },
            legend: {
                position: 'bottom',
                fontSize: '12px',
                labels: {
                    colors: ['#374151'],
                    useSeriesColors: false
                },
                markers: {
                    width: 8,
                    height: 8,
                    radius: 2
                }
            },
            stroke: {
                width: 3,
                colors: ['#fff']
            },
            tooltip: {
                y: {
                    formatter: function (val, opts) {
                        // Verifica se opts.series existe para evitar erros
                        if (opts && opts.series && Array.isArray(opts.series)) {
                            const total = opts.series.reduce((a, b) => a + b, 0);
                            const percentage = ((val / total) * 100).toFixed(1);
                            return `${val} inspeções (${percentage}%)`;
                        }
                        return `${val} inspeções`;
                    }
                }
            }
        };

        /* Gráfico 4: Tipo de Mobilização (Gráfico de Barras Empilhadas) */
        const optionsChart4 = {
            series: [{
                name: 'Nova',
                data: [2, 1, 0, 1] // Dados para Nova: Veículo Leve(2), Perfuratriz(1), Poliguindaste(0), Veículo leve Utilitário(1)
            }, {
                name: 'Renovação',
                data: [0, 0, 1, 0] // Dados para Renovação: Veículo Leve(0), Perfuratriz(0), Poliguindaste(1), Veículo leve Utilitário(0)
            }],
            chart: {
                type: 'bar',
                height: 200,
                stacked: true, // Barras empilhadas
                toolbar: {
                    show: false
                },
                background: 'transparent'
            },
            colors: ['#0d9488', '#d97706'], // Cores: teal escuro (Nova) e laranja (Renovação)
            plotOptions: {
                bar: {
                    horizontal: false,
                    dataLabels: {
                        position: 'top',
                    },
                    borderRadius: 4,
                    columnWidth: '60%'
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val > 0 ? val : ''; // Só mostra valor se maior que 0
                },
                style: {
                    fontSize: '11px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                },
                offsetY: -5
            },
            xaxis: {
                categories: ['Veículo Leve', 'Perfuratriz', 'Poliguindaste', 'Veículo leve Utilitário'], // Tipos de equipamento
                labels: {
                    style: {
                        fontSize: '10px',
                        colors: ['#374151']
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: ['#374151']
                    }
                }
            },
            legend: {
                position: 'top',
                fontSize: '12px',
                labels: {
                    colors: ['#374151'],
                    useSeriesColors: false
                },
                markers: {
                    width: 8,
                    height: 8,
                    radius: 2
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " inspeções";
                    }
                },
                style: {
                    fontSize: '12px'
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 3
            }
        };

        /* Gráfico 5: Equipamento Mobilizado por Empresa (Gráfico de Barras Empilhadas) */
        const optionsChart5 = {
            series: [{
                name: 'Perfuratriz',
                data: [50, 0, 0, 0] // Dados: Damasco Penna(50%), Essencis(0%), MDGEO(0%), WSP(0%)
            }, {
                name: 'Poliguindaste',
                data: [0, 100, 0, 0] // Dados: Damasco Penna(0%), Essencis(100%), MDGEO(0%), WSP(0%)
            }, {
                name: 'Veículo Leve',
                data: [0, 0, 100, 100] // Dados: Damasco Penna(0%), Essencis(0%), MDGEO(100%), WSP(100%)
            }, {
                name: 'Veículo leve Utilitário',
                data: [50, 0, 0, 0] // Dados: Damasco Penna(50%), Essencis(0%), MDGEO(0%), WSP(0%)
            }],
            chart: {
                type: 'bar',
                height: 200,
                stacked: true, // Barras empilhadas
                toolbar: {
                    show: false
                },
                background: 'transparent'
            },
            colors: ['#007D7E', '#C49102', '#A6C438', '#29ABE2'], // Cores específicas: Verde petróleo, Amarelo/laranja, Verde claro, Azul claro
            plotOptions: {
                bar: {
                    horizontal: false,
                    dataLabels: {
                        position: 'top',
                    },
                    borderRadius: 4,
                    columnWidth: '70%'
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    if (val > 0) {
                        // Obtém o nome da série atual
                        const seriesName = opts.w.config.series[opts.seriesIndex].name;
                        return seriesName + ' ' + val.toFixed(2) + '%';
                    }
                    return '';
                },
                style: {
                    fontSize: '10px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                },
                offsetY: 0
            },
            xaxis: {
                categories: ['Damasco Penna', 'Essencis', 'MDGEO', 'WSP'], // Nomes das empresas
                labels: {
                    style: {
                        fontSize: '12px',
                        colors: ['#374151']
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '12px',
                        colors: ['#374151']
                    }
                }
            },
            legend: {
                position: 'top',
                fontSize: '12px',
                labels: {
                    colors: ['#374151'],
                    useSeriesColors: false
                },
                markers: {
                    width: 10,
                    height: 10,
                    radius: 2
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val.toFixed(2) + '%';
                    }
                },
                style: {
                    fontSize: '12px'
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 3
            }
        };

        /* ======================================== */
        /* FUNÇÕES DE CARREGAMENTO E ATUALIZAÇÃO */
        /* ======================================== */
        
        /* Função para carregar dados do arquivo JSON */
        async function carregarDados() {
            try {
                const response = await fetch('dashboard_data.json');
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Erro ao carregar dados:', error);
                return null;
            }
        }

        /* Função para atualizar KPIs com dados do JSON */
        function atualizarKPIs(data) {
            if (data && data.kpis) {
                const kpiValues = document.querySelectorAll('.kpi-value');
                if (kpiValues.length >= 3) {
                    kpiValues[0].textContent = data.kpis.total_inspecoes || 0;
                    kpiValues[1].textContent = data.kpis.inspecoes_reprovadas || 0;
                    kpiValues[2].textContent = data.kpis.inspecoes_aprovadas || 0;
                }
            }
        }

        /* Função para atualizar gráficos com dados reais do JSON */
        function atualizarGraficos(data) {
            if (!data) return;

            /* Gráfico 1: Inspeções por Empresa */
            if (data.empresas) {
                const empresasLabels = Object.keys(data.empresas);
                const empresasValues = Object.values(data.empresas);
                
                optionsChart1.xaxis.categories = empresasLabels;
                optionsChart1.series[0].data = empresasValues;
                
                const chart1 = new ApexCharts(document.querySelector("#chart1"), optionsChart1);
                chart1.render();
            }

            /* Gráfico 2: Inspeções por Mês */
            if (data.datas) {
                const datasLabels = Object.keys(data.datas).map(data => {
                    const date = new Date(data);
                    return date.getDate() + ' de ' + date.toLocaleDateString('pt-BR', { month: 'short' });
                });
                const datasValues = Object.values(data.datas);
                
                optionsChart2.xaxis.categories = datasLabels;
                optionsChart2.series[0].data = datasValues;
                
                const chart2 = new ApexCharts(document.querySelector("#chart2"), optionsChart2);
                chart2.render();
            }

            /* Gráfico 3: Tipo de Inspeção */
            if (data.tipos_inspecao) {
                const tiposLabels = Object.keys(data.tipos_inspecao);
                const tiposValues = Object.values(data.tipos_inspecao);
                
                optionsChart3.labels = tiposLabels;
                optionsChart3.series = tiposValues;
                
                const chart3 = new ApexCharts(document.querySelector("#chart3"), optionsChart3);
                chart3.render();
            }

            /* Gráfico 4: Tipo de Mobilização - Usando dados estáticos */
            // Comentado para usar dados estáticos em vez dos dados do JSON
            /*
            if (data.tipos_equipamento) {
                const equipLabels = Object.keys(data.tipos_equipamento);
                const equipValues = Object.values(data.tipos_equipamento);
                
                optionsChart4.xaxis.categories = equipLabels;
                optionsChart4.series[0].data = equipValues;
                optionsChart4.series[1].data = equipValues.map(val => Math.floor(val * 0.3)); // Simula dados de renovação
                
                const chart4 = new ApexCharts(document.querySelector("#chart4"), optionsChart4);
                chart4.render();
            }
            */
            
            // Renderiza o gráfico 4 com dados estáticos
            const chart4 = new ApexCharts(document.querySelector("#chart4"), optionsChart4);
            chart4.render();

            /* Gráfico 5: Equipamento Mobilizado por Empresa */
            if (data.equipamento_por_empresa) {
                const empresas = Object.keys(data.equipamento_por_empresa);
                const equipamentos = ['Perfuratriz', 'Poliguindaste', 'Veículo Leve', 'Veículo leve Utilitário'];
                
                optionsChart5.xaxis.categories = empresas;
                
                // Cria séries para cada tipo de equipamento
                const series = equipamentos.map(equip => {
                    const equipData = empresas.map(empresa => {
                        return data.equipamento_por_empresa[empresa]?.[equip] || 0;
                    });
                    return {
                        name: equip,
                        data: equipData
                    };
                });
                
                optionsChart5.series = series;
                
                const chart5 = new ApexCharts(document.querySelector("#chart5"), optionsChart5);
                chart5.render();
            }
        }

        /* ======================================== -->
        /* INICIALIZAÇÃO DO DASHBOARD -->
        /* ======================================== */
        
        /* Event listener para quando a página carregar */
        document.addEventListener('DOMContentLoaded', async function() {
            // Carrega dados do arquivo JSON
            const dados = await carregarDados();
            
            // Atualiza KPIs com dados reais
            atualizarKPIs(dados);
            
            // Atualiza gráficos com dados reais
            atualizarGraficos(dados);
            
            // Debug: verifica se os dados foram carregados corretamente
            console.log('Dados carregados:', dados);
            console.log('Timestamp:', new Date().getTime());
            if (dados && dados.equipamento_por_empresa) {
                console.log('Dados equipamento por empresa:', dados.equipamento_por_empresa);
            }
        });
    </script>
</body>
</html>