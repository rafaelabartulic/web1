
console.log("JavaScript carregado!");

// Elementos HTML
const form = document.getElementById("formAgendamento");
const campoData = document.getElementById("data");
const campoHorario = document.getElementById("horario");
const listaAgendamentos = document.getElementById("listaAgendamentos");
const mensagem = document.getElementById("mensagem");

// Horários disponíveis
const horariosDisponiveis = [
    "08:00",
    "09:00",
    "10:00",
    "11:00",
    "13:00",
    "14:00",
    "15:00",
    "16:00",
    "17:00"
];

// Carregar agendamentos salvos
let agendamentos = JSON.parse(
    localStorage.getItem("agendamentos")
) || [];

// Configurar data mínima como hoje
const hoje = new Date();

const hojeFormatado = [
    hoje.getFullYear(),
    String(hoje.getMonth() + 1).padStart(2, "0"),
    String(hoje.getDate()).padStart(2, "0")
].join("-");

campoData.min = hojeFormatado;


// ATUALIZAR HORÁRIOS DISPONÍVEIS
campoData.addEventListener("change", function() {

    const dataSelecionada = campoData.value;

    campoHorario.innerHTML = "";

    const opcaoInicial = document.createElement("option");

    opcaoInicial.value = "";
    opcaoInicial.textContent = "Selecione um horário";

    campoHorario.appendChild(opcaoInicial);

    if (!dataSelecionada) return;

    horariosDisponiveis.forEach(horario => {

        const ocupado = agendamentos.some(agendamento =>
            agendamento.data === dataSelecionada &&
            agendamento.horario === horario
        );

        if (!ocupado) {

            const option = document.createElement("option");

            option.value = horario;
            option.textContent = horario;

            campoHorario.appendChild(option);

        }

    });

    if (campoHorario.options.length === 1) {
        campoHorario.options[0].textContent =
            "Nenhum horário disponível";
    }

});


// SALVAR AGENDAMENTOS
function salvarAgendamentos() {

    localStorage.setItem(
        "agendamentos",
        JSON.stringify(agendamentos)
    );

}


// REALIZAR AGENDAMENTO
form.addEventListener("submit", function(event) {

    event.preventDefault();

    const nome = document.getElementById("nome").value.trim();
    const telefone = document.getElementById("telefone").value.trim();
    const servico = document.getElementById("servico").value;
    const data = campoData.value;
    const horario = campoHorario.value;

    // Validar campos
    if (!nome || !telefone || !servico || !data || !horario) {

        mensagem.textContent = "Preencha todos os campos.";
        mensagem.style.color = "red";

        return;
    }

    // Verificar horário duplicado
    const horarioOcupado = agendamentos.some(agendamento =>
        agendamento.data === data &&
        agendamento.horario === horario
    );

    if (horarioOcupado) {

        mensagem.textContent = "Este horário já foi reservado.";
        mensagem.style.color = "red";

        return;
    }

    // Verificar se a data e horário estão no futuro
    const dataHorario = new Date(`${data}T${horario}:00`);

    if (dataHorario <= new Date()) {

        mensagem.textContent = "Escolha um horário futuro.";
        mensagem.style.color = "red";

        return;
    }

    // Criar novo agendamento
    const novoAgendamento = {

        id: Date.now(),
        nome: nome,
        telefone: telefone,
        servico: servico,
        data: data,
        horario: horario

    };

    agendamentos.push(novoAgendamento);

    salvarAgendamentos();

    mensagem.textContent = "Agendamento realizado com sucesso!";
    mensagem.style.color = "green";

    // Limpar formulário
    form.reset();

    campoHorario.innerHTML =
        '<option value="">Selecione uma data primeiro</option>';

    // Atualizar lista
    mostrarAgendamentos();

});


// MOSTRAR AGENDAMENTOS
function mostrarAgendamentos() {

    listaAgendamentos.innerHTML = "";

    if (agendamentos.length === 0) {

        listaAgendamentos.textContent =
            "Nenhum agendamento realizado.";

        return;
    }

    // Ordenar por data e horário
    const ordenados = [...agendamentos].sort((a, b) =>
        (a.data + a.horario).localeCompare(b.data + b.horario)
    );

    ordenados.forEach(agendamento => {

        const div = document.createElement("div");

        div.className = "agendamento";

        const dataFormatada = agendamento.data
            .split("-")
            .reverse()
            .join("/");

        // Criar informações do agendamento
        const dados = [
            ["Cliente:", agendamento.nome],
            ["Telefone:", agendamento.telefone],
            ["Serviço:", agendamento.servico],
            ["Data:", dataFormatada],
            ["Horário:", agendamento.horario]
        ];

        dados.forEach(([titulo, valor]) => {

            const p = document.createElement("p");
            const strong = document.createElement("strong");

            strong.textContent = titulo + " ";

            p.appendChild(strong);
            p.appendChild(document.createTextNode(valor));

            div.appendChild(p);

        });

        // Botão cancelar
        const botao = document.createElement("button");

        botao.className = "btn-cancelar";
        botao.textContent = "Cancelar";

        botao.addEventListener("click", function() {
            cancelarAgendamento(agendamento.id);
        });

        div.appendChild(botao);

        listaAgendamentos.appendChild(div);

    });

}


// CANCELAR AGENDAMENTO
function cancelarAgendamento(id) {

    agendamentos = agendamentos.filter(
        agendamento => agendamento.id !== id
    );

    salvarAgendamentos();

    mostrarAgendamentos();

    // Atualizar horários disponíveis
    if (campoData.value) {

        campoData.dispatchEvent(
            new Event("change")
        );

    }

}


// CARREGAR AGENDAMENTOS AO ABRIR A PÁGINA
mostrarAgendamentos();

console.log("Sistema de agendamento iniciado!");
