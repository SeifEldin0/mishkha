import api from "@/api/axios";

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  role: string;
}

export interface AuthResponse {
  user: User;
  token: string;
  message: string;
}

export const authService = {
  async login(credentials: LoginCredentials): Promise<AuthResponse> {
    const response = await api.post("/login", credentials);
    return response.data;
  },

  async register(data: RegisterData): Promise<AuthResponse> {
    const response = await api.post("/register", data);
    return response.data;
  },

  async logout(): Promise<void> {
    await api.post("/logout");
  },

  async getUser(): Promise<User> {
    const response = await api.get("/user");
    return response.data.user || response.data;
  },

  setToken(token: string) {
    localStorage.setItem("token", token);
    api.defaults.headers.common["Authorization"] = `Bearer ${token}`;
  },

  getToken(): string | null {
    return localStorage.getItem("token");
  },

  removeToken() {
    localStorage.removeItem("token");
    delete api.defaults.headers.common["Authorization"];
  },

  isAuthenticated(): boolean {
    return !!this.getToken();
  },
};

// Legacy exports for backward compatibility
export const login = authService.login;
export const logout = authService.logout;
export const getUser = authService.getUser;
