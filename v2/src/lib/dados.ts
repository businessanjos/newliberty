import { db } from './db';

export type Contato = {
  id: number; nome: string; telefone: string; cidade: string | null;
  estagio: number; score: number; followup_ativo: number; conversa_resolvida: number;
  atendente: string | null; criado_em: string; ultima_mensagem_em: string | null;
};

export type Mensagem = {
  id: number; contato_id: number; texto: string; do_contato: number;
  autor: string; criada_em: string;
};

export type Historico = {
  id: number; de_estagio: number | null; para_estagio: number;
  motivo: string; origem: string; criado_em: string;
};

export function listarContatos(): Contato[] {
  return db()
    .prepare('SELECT * FROM contatos ORDER BY datetime(ultima_mensagem_em) DESC')
    .all() as Contato[];
}

export function buscarContato(id: number): Contato | undefined {
  return db().prepare('SELECT * FROM contatos WHERE id = ?').get(id) as Contato | undefined;
}

export function mensagensDo(contatoId: number): Mensagem[] {
  return db()
    .prepare('SELECT * FROM mensagens WHERE contato_id = ? ORDER BY datetime(criada_em) ASC')
    .all(contatoId) as Mensagem[];
}

export function historicoDo(contatoId: number): Historico[] {
  return db()
    .prepare('SELECT * FROM historico_funil WHERE contato_id = ? ORDER BY datetime(criado_em) ASC')
    .all(contatoId) as Historico[];
}

export function tagsDo(contatoId: number): { nome: string; tipo: string }[] {
  return db()
    .prepare(
      `SELECT t.nome, t.tipo FROM tags t
       JOIN contato_tags ct ON ct.tag_id = t.id
       WHERE ct.contato_id = ? ORDER BY t.tipo, t.nome`,
    )
    .all(contatoId) as { nome: string; tipo: string }[];
}

export function agendamentoDo(contatoId: number) {
  return db()
    .prepare(
      `SELECT * FROM agendamentos WHERE contato_id = ?
       ORDER BY datetime(inicio) DESC LIMIT 1`,
    )
    .get(contatoId) as { id: number; inicio: string; modalidade: string; situacao: string } | undefined;
}

export function ultimaMensagemDe(contatoId: number): Mensagem | undefined {
  return db()
    .prepare('SELECT * FROM mensagens WHERE contato_id = ? ORDER BY datetime(criada_em) DESC LIMIT 1')
    .get(contatoId) as Mensagem | undefined;
}

export function contagemPorEstagio(): Record<number, number> {
  const linhas = db()
    .prepare('SELECT estagio, COUNT(*) AS total FROM contatos GROUP BY estagio')
    .all() as { estagio: number; total: number }[];
  return Object.fromEntries(linhas.map((l) => [l.estagio, l.total]));
}

/** Elegibilidade da régua, com os filtros que valiam no original. */
export function elegiveisFollowUp(): Contato[] {
  return db()
    .prepare(
      `SELECT * FROM contatos
       WHERE followup_ativo = 1 AND conversa_resolvida = 0 AND atendente IS NULL
       ORDER BY datetime(ultima_mensagem_em) ASC`,
    )
    .all() as Contato[];
}
