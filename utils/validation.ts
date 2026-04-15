import {
  ALLOWED_LANGUAGES,
  ALLOWED_MODELS,
  MAX_CODE_LENGTH,
} from './constants';

export function validateTranslateRequest(body: unknown): {
  valid: boolean;
  error?: string;
} {
  if (!body || typeof body !== 'object') {
    return { valid: false, error: 'Invalid request body.' };
  }

  const { inputLanguage, outputLanguage, inputCode, model, apiKey } =
    body as Record<string, unknown>;

  if (typeof inputLanguage !== 'string' || typeof outputLanguage !== 'string') {
    return { valid: false, error: 'Invalid language selection.' };
  }

  if (
    !ALLOWED_LANGUAGES.includes(
      inputLanguage as (typeof ALLOWED_LANGUAGES)[number],
    )
  ) {
    return { valid: false, error: 'Invalid input language.' };
  }

  if (
    !ALLOWED_LANGUAGES.includes(
      outputLanguage as (typeof ALLOWED_LANGUAGES)[number],
    )
  ) {
    return { valid: false, error: 'Invalid output language.' };
  }

  if (inputLanguage === outputLanguage) {
    return {
      valid: false,
      error: 'Input and output languages must be different.',
    };
  }

  if (typeof inputCode !== 'string' || inputCode.length === 0) {
    return { valid: false, error: 'Input code is required.' };
  }

  if (inputCode.length > MAX_CODE_LENGTH) {
    return {
      valid: false,
      error: `Input code exceeds maximum length of ${MAX_CODE_LENGTH} characters.`,
    };
  }

  if (
    typeof model !== 'string' ||
    !ALLOWED_MODELS.includes(model as (typeof ALLOWED_MODELS)[number])
  ) {
    return { valid: false, error: 'Invalid model selection.' };
  }

  if (apiKey !== undefined && typeof apiKey !== 'string') {
    return { valid: false, error: 'Invalid API key format.' };
  }

  return { valid: true };
}
