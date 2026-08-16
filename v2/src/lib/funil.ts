import { db, agora } from './db';

/**
 * O funil da Liberty, com o dono de cada transição explícito.
 * Extraído de App\Enums\KanbanListStatus do projeto original.
 */
export const ESTAGIOS = [
  { id: 1, nome: 'Mensagens',    cor: 's1', dono: 'automático', descricao: 'Primeiro contato recebido' },
  { id: 2, nome: 'Conversas',    cor: 's2', dono: 'automático', descricao: 'Lead respondeu ao menos duas vezes' },
  { id: 3, nome: 'Agendamentos', cor: 's3', dono: 'IA',         descricao: 'Consulta marcada na agenda' },
  { id: 4, nome: 'Confirmação',  cor: 's4', dono: 'IA',         descricao: 'Lead confirmou que vai comparecer' },
  { id: 5, nome: 'Consultas',    cor: 's5', dono: 'IA',         descricao: 'Lead chegou ao local' },
  { id: 6, nome: 'Vendas',       cor: 's6', dono: 'humano',     descricao: 'Fechamento — sempre manual' },
  { id: 7, nome: 'No show',      cor: 'sx', dono: 'rotina',     descricao: 'Faltou ou cancelou' },
] as const;

export const NO_SHOW = 7;
export const VENDAS = 6;

export function estagio(id: number) {
  return ESTAGIOS.find((e) => e.id === id) ?? ESTAGIOS[0];
}

export type Origem = 'automático' | 'IA' | 'humano' | 'rotina';

/**
 * Move o contato de estágio.
 *
 * Regra herdada do original: o avanço é monotônico — a IA e as rotinas nunca
 * regridem um lead, para o funil não desandar por interpretação errada de uma
 * frase. No show é a única exceção, porque é desvio e não retrocesso.
 * Um humano pode mover para onde quiser: é ele quem manda.
 */
export function moverEstagio(
  contatoId: number,
  destino: number,
  motivo: string,
  origem: Origem,
): { ok: boolean; recusa?: string } {
  const d = db();
  const atual = d
    .prepare('SELECT estagio FROM contatos WHERE id = ?')
    .get(contatoId) as { estagio: number } | undefined;

  if (!atual) return { ok: false, recusa: 'Contato não encontrado' };
  if (atual.estagio === destino) return { ok: false, recusa: 'O contato já está neste estágio' };

  const regressao = destino < atual.estagio && destino !== NO_SHOW;
  if (regressao && origem !== 'humano') {
    return { ok: false, recusa: 'Retrocesso bloqueado — só um humano pode voltar um lead de estágio' };
  }

  d.prepare('UPDATE contatos SET estagio = ? WHERE id = ?').run(destino, contatoId);
  d.prepare(
    `INSERT INTO historico_funil (contato_id, de_estagio, para_estagio, motivo, origem, criado_em)
     VALUES (?, ?, ?, ?, ?, ?)`,
  ).run(contatoId, atual.estagio, destino, motivo, origem, agora());

  aplicarEfeitosColaterais(contatoId, destino);
  return { ok: true };
}

/**
 * As flags de follow-up seguem o estágio.
 *
 * No original isso vivia espalhado por GoogleAgendaTools em quatro pontos
 * diferentes, e o encerramento de ciclo nunca acontecia. Aqui é um lugar só.
 */
function aplicarEfeitosColaterais(contatoId: number, destino: number) {
  const d = db();
  const set = (followup: number, resolvida: number) =>
    d
      .prepare('UPDATE contatos SET followup_ativo = ?, conversa_resolvida = ? WHERE id = ?')
      .run(followup, resolvida, contatoId);

  switch (destino) {
    case 3: // Agendou: para de perseguir
    case 4: // Confirmou: idem
    case 5: // Compareceu
    case 6: // Vendeu
      set(0, 1);
      break;
    case 7: // No show: volta para a régua
      set(1, 0);
      break;
  }
}

/** Estágio automático por volume de mensagens — herdado do original. */
export function avancarPorVolume(contatoId: number) {
  const d = db();
  const linha = d
    .prepare(
      `SELECT c.estagio, COUNT(m.id) AS total
       FROM contatos c LEFT JOIN mensagens m ON m.contato_id = c.id AND m.do_contato = 1
       WHERE c.id = ? GROUP BY c.id`,
    )
    .get(contatoId) as { estagio: number; total: number } | undefined;

  if (!linha) return;
  if (linha.estagio === 1 && linha.total >= 2) {
    moverEstagio(contatoId, 2, 'Lead respondeu duas vezes', 'automático');
  }
}
