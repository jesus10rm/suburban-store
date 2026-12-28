FROM maven:3.9-eclipse-temurin-21 AS build
WORKDIR /app
COPY pom.xml .
COPY src ./src
RUN mvn -q -B package

FROM tomcat:10.1-jdk21-temurin
COPY --from=build /app/target/suburban-store.war /usr/local/tomcat/webapps/
