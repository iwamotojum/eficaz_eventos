# Services

Services contêm as regras de negócio da aplicação.

**Regras invioláveis:**
- Sempre lançam exceções tipadas (`App\Exceptions\*Exception`) para sinalizar erros — nunca retornar `false` ou `null`
- Controllers nunca chamam Eloquent diretamente para operações de inscrição/cancelamento — sempre via Service
- A ordem das validações em `subscribe()` é parte do contrato público — não reordenar sem atualizar os testes
