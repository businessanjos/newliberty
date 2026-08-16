import { notFound } from 'next/navigation';
import Lista from '../Lista';
import { ESTAGIOS, estagio } from '@/lib/funil';
import {
  buscarContato, mensagensDo, historicoDo, tagsDo, agendamentoDo,
} from '@/lib/dados';
import { receberMensagem, responder, moverContato, alternarAtendente } from '@/lib/acoes';

export const dynamic = 'force-dynamic';

const hora = (iso: string) =>
  new Date(iso).toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });

export default async function Conversa({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  const contatoId = Number(id);
  const c = buscarContato(contatoId);
  if (!c) notFound();

  const mensagens = mensagensDo(contatoId);
  const historico = historicoDo(contatoId);
  const tags = tagsDo(contatoId);
  const ag = agendamentoDo(contatoId);
  const est = estagio(c.estagio);

  async function enviarDoLead(fd: FormData) {
    'use server';
    const t = String(fd.get('texto') ?? '').trim();
    if (t) await receberMensagem(contatoId, t);
  }
  async function enviarDaCasa(fd: FormData) {
    'use server';
    const t = String(fd.get('texto') ?? '').trim();
    if (t) await responder(contatoId, t, c!.atendente ? 'humano' : 'ia');
  }
  async function mover(fd: FormData) {
    'use server';
    await moverContato(contatoId, Number(fd.get('destino')), 'humano');
  }
  async function alternar() {
    'use server';
    await alternarAtendente(contatoId);
  }

  return (
    <div className="split">
      <Lista ativo={contatoId} />

      <section className="painel">
        <div className="painel-cab">
          {c.nome} · {c.cidade} · {est.nome}
        </div>

        <div className="thread">
          {mensagens.map((m) => (
            <div
              key={m.id}
              className={`bolha ${m.do_contato ? 'deles' : `nossa${m.autor === 'humano' ? ' humano' : ''}`}`}
            >
              {m.texto}
              <span className="quando">
                {hora(m.criada_em)}
                {!m.do_contato && ` · ${m.autor === 'humano' ? 'atendente' : 'IA'}`}
              </span>
            </div>
          ))}
          {mensagens.length === 0 && <p className="vazio">Nenhuma mensagem ainda.</p>}
        </div>

        <form action={enviarDaCasa} className="compositor">
          <input name="texto" placeholder={c.atendente ? 'Responder como atendente…' : 'Responder como IA…'} autoComplete="off" />
          <button className="btn forte" type="submit">Enviar</button>
        </form>
        <form action={enviarDoLead} className="compositor" style={{ borderTop: 0, paddingTop: 0 }}>
          <input name="texto" placeholder="Simular mensagem recebida do lead…" autoComplete="off" />
          <button className="btn" type="submit">Simular</button>
        </form>
      </section>

      <aside className="painel">
        <div className="painel-cab">Ficha do lead</div>
        <div className="painel-corpo">
          <div className="ficha-linha"><span className="k">Telefone</span><span className="v mono">{c.telefone}</span></div>
          <div className="ficha-linha"><span className="k">Estágio</span><span className="v">{est.nome}</span></div>
          <div className="ficha-linha"><span className="k">Score</span><span className="v mono">{c.score}/100</span></div>
          <div className="ficha-linha">
            <span className="k">Follow-up</span>
            <span className="v">
              {c.followup_ativo && !c.conversa_resolvida ? 'na régua' : 'fora da régua'}
            </span>
          </div>
          {ag && (
            <div className="ficha-linha">
              <span className="k">Consulta</span>
              <span className="v">{hora(ag.inicio)} · {ag.modalidade} · {ag.situacao}</span>
            </div>
          )}

          <div className="ficha-linha" style={{ alignItems: 'flex-start' }}>
            <span className="k">Tags</span>
            <span className="v" style={{ display: 'flex', flexWrap: 'wrap', gap: '.25rem' }}>
              {tags.map((t) => <span key={t.nome} className="tag">{t.nome}</span>)}
            </span>
          </div>

          <form action={alternar}>
            <button className="btn mini" type="submit">
              {c.atendente ? 'Devolver conversa para a IA' : 'Assumir conversa (silencia a IA)'}
            </button>
          </form>
          <div className="aviso">
            {c.atendente
              ? <>A IA está <b>silenciada</b> nesta conversa porque um atendente assumiu.</>
              : <>A IA responde automaticamente. Assumir a conversa a silencia na hora.</>}
          </div>

          <div className="painel-cab" style={{ margin: '.3rem -.8rem 0', borderTop: '1px solid var(--hair)' }}>
            Mover para
          </div>
          <form action={mover} style={{ display: 'flex', gap: '.4rem' }}>
            <select name="destino" className="btn" style={{ flex: 1 }} defaultValue={c.estagio}>
              {ESTAGIOS.map((e) => <option key={e.id} value={e.id}>{e.nome}</option>)}
            </select>
            <button className="btn" type="submit">Mover</button>
          </form>

          <div className="painel-cab" style={{ margin: '.3rem -.8rem 0', borderTop: '1px solid var(--hair)' }}>
            Trilha no funil
          </div>
          <div className="trilha">
            {historico.map((h) => {
              const e = estagio(h.para_estagio);
              return (
                <div key={h.id} className="passo" style={{ ['--c' as string]: `var(--${e.cor})` }}>
                  <span className="marca-p" />
                  <span className="txt">
                    {e.nome}
                    <br />
                    <span className="quem">{h.origem} · {hora(h.criado_em)}</span>
                  </span>
                </div>
              );
            })}
          </div>
        </div>
      </aside>
    </div>
  );
}
