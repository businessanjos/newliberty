import { DatabaseSync } from 'node:sqlite';

/**
 * Popula o banco na primeira execução com leads de exemplo, distribuídos
 * pelos estágios do funil, para que as telas nasçam com conteúdo real.
 */
export function semearSeVazio(d: DatabaseSync) {
  const { total } = d.prepare('SELECT COUNT(*) AS total FROM contatos').get() as { total: number };
  if (total > 0) return;

  const TAGS = [
    ['QUENTE', 'classificação'], ['MORNO', 'classificação'], ['FRIO', 'classificação'],
    ['RÁPIDO', 'aceleração'], ['MÉDIO', 'aceleração'], ['LENTO', 'aceleração'],
    ['IGNOROU', 'sinal'], ['EMAGRECIMENTO', 'interesse'], ['PREÇO', 'objeção'],
  ];
  for (const [nome, tipo] of TAGS) {
    d.prepare('INSERT INTO tags (nome, tipo) VALUES (?, ?)').run(nome, tipo);
  }

  const hMenos = (h: number) => new Date(Date.now() - h * 3600_000).toISOString();
  const hMais = (h: number) => new Date(Date.now() + h * 3600_000).toISOString();

  type Semente = {
    nome: string; tel: string; cidade: string; estagio: number; score: number;
    horas: number; tags: string[]; conversa: [string, 0 | 1][];
    agendamento?: { emHoras: number; modalidade: string };
  };

  const LEADS: Semente[] = [
    {
      nome: 'Juliana Ferraz', tel: '+55 45 99812-4471', cidade: 'Foz do Iguaçu',
      estagio: 1, score: 20, horas: 0.4, tags: ['FRIO'],
      conversa: [['Oi, vi o anúncio de vocês', 1]],
    },
    {
      nome: 'Patrícia Nogueira', tel: '+55 41 99730-1188', cidade: 'Curitiba',
      estagio: 2, score: 55, horas: 1.2, tags: ['MORNO', 'EMAGRECIMENTO', 'RÁPIDO'],
      conversa: [
        ['Oi! Queria saber sobre o acompanhamento', 1],
        ['Olá! Como é o seu nome?', 0],
        ['Patrícia', 1],
        ['Prazer, Patrícia! Qual seu principal objetivo no momento?', 0],
        ['Quero emagrecer de forma definitiva, já tentei de tudo', 1],
      ],
    },
    {
      nome: 'Renata Belmonte', tel: '+55 45 99911-3320', cidade: 'Cascavel',
      estagio: 3, score: 85, horas: 3, tags: ['QUENTE', 'EMAGRECIMENTO'],
      agendamento: { emHoras: 26, modalidade: 'Presencial' },
      conversa: [
        ['Boa tarde, quanto custa a avaliação?', 1],
        ['Boa tarde! O valor da consulta é R$ 350, pode ser no pix', 0],
        ['Consigo essa semana?', 1],
        ['Tenho dois encaixes: quinta à tarde ou sexta de manhã. Qual funciona melhor?', 0],
        ['Quinta à tarde', 1],
        ['Perfeito! Dentro do turno consigo 15h20 ou 16h40', 0],
        ['15h20 tá ótimo', 1],
        ['Agendado dia 18/08 às 15h20 na unidade Cascavel. Te espero!', 0],
      ],
    },
    {
      nome: 'Camila Restivo', tel: '+55 45 99654-8890', cidade: 'Foz do Iguaçu',
      estagio: 4, score: 90, horas: 5, tags: ['QUENTE', 'RÁPIDO'],
      agendamento: { emHoras: 12, modalidade: 'Presencial' },
      conversa: [
        ['Oi, confirmando minha consulta de amanhã', 1],
        ['Oi Camila! Confirmado: amanhã às 10h, unidade Foz. Te espero!', 0],
        ['Perfeito, estarei lá', 1],
      ],
    },
    {
      nome: 'Aline Prudente', tel: '+55 44 99201-7745', cidade: 'Maringá',
      estagio: 5, score: 95, horas: 0.1, tags: ['QUENTE'],
      agendamento: { emHoras: -0.2, modalidade: 'Presencial' },
      conversa: [
        ['Me sinaliza assim que chegar, ok? Quero deixar tudo pronto pra você.', 0],
        ['Cheguei! Estou na recepção', 1],
      ],
    },
    {
      nome: 'Débora Sanches', tel: '+55 45 99887-2210', cidade: 'Foz do Iguaçu',
      estagio: 6, score: 100, horas: 30, tags: ['QUENTE'],
      conversa: [
        ['Fechei o programa completo, muito obrigada!', 1],
        ['Que alegria, Débora! Vamos juntas até o fim 💚', 0],
      ],
    },
    {
      nome: 'Marcela Tavares', tel: '+55 41 99566-9034', cidade: 'Curitiba',
      estagio: 7, score: 40, horas: 20, tags: ['IGNOROU', 'LENTO'],
      conversa: [
        ['Queria remarcar, não consegui ir', 1],
        ['Sem problema! Me diz qual dia fica melhor pra você', 0],
      ],
    },
    {
      nome: 'Simone Andrade', tel: '+55 45 99123-4567', cidade: 'Medianeira',
      estagio: 2, score: 45, horas: 9, tags: ['MORNO', 'PREÇO', 'LENTO'],
      conversa: [
        ['Oi, qual o valor do tratamento completo?', 1],
        ['Oi! Cada caso tem um plano específico. Na avaliação a gente alinha isso com clareza. Podemos avançar?', 0],
        ['Vou pensar', 1],
      ],
    },
  ];

  const insC = d.prepare(
    `INSERT INTO contatos (nome, telefone, cidade, estagio, score, followup_ativo, conversa_resolvida, criado_em, ultima_mensagem_em)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`,
  );
  const insM = d.prepare(
    'INSERT INTO mensagens (contato_id, texto, do_contato, autor, criada_em) VALUES (?, ?, ?, ?, ?)',
  );
  const insH = d.prepare(
    `INSERT INTO historico_funil (contato_id, de_estagio, para_estagio, motivo, origem, criado_em)
     VALUES (?, ?, ?, ?, ?, ?)`,
  );

  for (const l of LEADS) {
    const encerrado = l.estagio >= 3 && l.estagio !== 7;
    const info = insC.run(
      l.nome, l.tel, l.cidade, l.estagio, l.score,
      encerrado ? 0 : 1, encerrado ? 1 : 0,
      hMenos(l.horas + l.conversa.length), hMenos(l.horas),
    );
    const id = Number(info.lastInsertRowid);

    l.conversa.forEach(([texto, doContato], i) => {
      insM.run(id, texto, doContato, doContato ? 'lead' : 'ia',
        hMenos(l.horas + (l.conversa.length - i) * 0.05));
    });

    for (const nome of l.tags) {
      const t = d.prepare('SELECT id FROM tags WHERE nome = ?').get(nome) as { id: number };
      d.prepare('INSERT OR IGNORE INTO contato_tags (contato_id, tag_id) VALUES (?, ?)').run(id, t.id);
    }

    if (l.agendamento) {
      d.prepare(
        'INSERT INTO agendamentos (contato_id, inicio, modalidade, situacao, criado_em) VALUES (?, ?, ?, ?, ?)',
      ).run(id, hMais(l.agendamento.emHoras), l.agendamento.modalidade,
        l.estagio === 7 ? 'faltou' : 'marcado', hMenos(l.horas));
    }

    // Reconstitui a trilha de estágios já percorrida
    const trilha = l.estagio === 7 ? [1, 2, 3, 7] : Array.from({ length: l.estagio }, (_, i) => i + 1);
    let anterior: number | null = null;
    trilha.forEach((e, i) => {
      const donos: Record<number, string> = { 1: 'automático', 2: 'automático', 3: 'IA', 4: 'IA', 5: 'IA', 6: 'humano', 7: 'rotina' };
      insH.run(id, anterior, e,
        anterior === null ? 'Primeira mensagem recebida' : `Avançou para ${e}`,
        donos[e], hMenos(l.horas + (trilha.length - i) * 1.5));
      anterior = e;
    });
  }
}
