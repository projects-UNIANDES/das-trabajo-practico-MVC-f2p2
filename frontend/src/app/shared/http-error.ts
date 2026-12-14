import { HttpErrorResponse } from '@angular/common/http';

export function describeHttpError(error: unknown): string {
  if (!(error instanceof HttpErrorResponse)) {
    return 'Ocurrió un error inesperado.';
  }

  if (error.status === 0) {
    return 'No se pudo conectar con la API. Verifica que Apache (MAMP) esté encendido.';
  }

  const body = error.error as { message?: string; errors?: Record<string, string> } | null;
  if (body?.errors) {
    return Object.values(body.errors).join(' ');
  }

  return body?.message ?? `La solicitud falló (${error.status}).`;
}
