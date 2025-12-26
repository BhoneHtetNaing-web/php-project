from pydantic import BaseModel, EmailStr

class EmployeeBase(BaseModel):
    name: str
    position: str 
    email: EmailStr

class EmployeeCreate(EmployeeBase):
    pass

class EmployeeUpdate(EmployeeBase):
    pass

class Employee(EmployeeBase):
    id: int 

    class Config:
        from_attributes_mode = True