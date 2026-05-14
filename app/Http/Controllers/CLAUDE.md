# Controllers

Controllers são finos: validam via FormRequest, autorizam via Policy, delegam regras de negócio ao Service.

- Nunca usar Eloquent diretamente para regras de inscrição/cancelamento — chamar `SubscriptionService`
- Nunca chamar `$request->validate()` — usar FormRequest
- Nunca checar autorização com `if` manual — usar `$this->authorize()` ou Policy no FormRequest
