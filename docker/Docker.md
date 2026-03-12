# 一、基本命令
docker run
---
> **1. 用于创建并启动一个新的容器。**
> 
> **2. 语法示例**：`docker run [OPTIONS] IMAGE [COMMAND] [ARG...]`
> 
> **3. 常用选项**：
>> * `-d`: 后台运行容器（分离模式）。
>> * `-p <hostPort>:<containerPort>`: 将主机端口映射到容器端口。
>> * `--name <name>`: 给容器指定一个名字。
>> * `-v <hostPath>:<containerPath>`: 挂载主机卷到容器。
>> * `--rm`: 容器退出时自动删除。

docker ps
---
> **1. 用于列出正在运行的容器。**
> 
> **2. 语法示例**：`docker ps [OPTIONS]`
> 
> **3. 常用选项**：
>> * `-a`: 列出所有容器（包括停止的）。

docker images
---
> **1. 列出所有本地存储的 Docker 镜像。**
> 
> **2. 语法示例**：`docker images [OPTIONS]`

docker build
---
> **1. 从 Dockerfile 构建一个新的镜像。**
> 
> **2. 语法示例**：`docker build [OPTIONS] PATH | URL | -`
> 
> **3. 常用选项**： 
>> * `-t` <name>: 为镜像指定一个标签名称。

docker commit
---
> **1. 命令用于创建一个新的 Docker 镜像，该镜像基于现有容器的当前状态。这在需要保存正在运行的容器的修改并将这些修改创建为一个新的 Docker 镜像时非常有用。**
>
> **2. 语法示例**：`docker commit [OPTIONS] CONTAINER [REPOSITORY[:TAG]]`
>> * `CONTAINER`: 你想要提交的容器的 ID 或名称。
>> * `REPOSITORY[:TAG]`: 新镜像的名称和标签（可选）。如果不指定，Docker 将为你生成一个随机的名称和标签。
>
> **3. 常用选项**：
>> * `-m 或 --message`: 为提交提供一条注释信息，以描述这次提交的改变。
>> * `-a 或 --author`: 设置提交镜像的作者信息。
>> * `-p 或 --pause`: 提交时暂停容器（默认启用）。关闭暂停可在某些需要保持运行的应用中减少停机时间。

docker exec
---
> **1. 启动一个已经在运行的容器中的进程。**
> 
> **2. 语法示例**：`docker exec [OPTIONS] CONTAINER COMMAND [ARG...]`
> 
> **3. 常用选项**： 
>> * `-it`: 以交互模式运行，通常用于执行 shell。

docker stop
---
> **1. 停止一个运行中的容器。**
> 
> **2. 语法示例**：`docker stop CONTAINER [CONTAINER...]`

docker rm
---
> **1. 删除一个或多个停止状态的容器。**
> 
> **2. 语法示例**：`docker rm [OPTIONS] CONTAINER [CONTAINER...]`

docker rmi
---
> **1. 删除一个或多个 Docker 镜像。**
> 
> **2. 语法示例**：`docker rmi [OPTIONS] IMAGE [IMAGE...]`

docker pull
---
> **1. 从 Docker 仓库下载镜像。**
> 
> **2. 语法示例**：`docker pull [OPTIONS] NAME[:TAG|@DIGEST]`

docker push
---
> **1. 将本地镜像上传到 Docker 仓库。**
> 
> **2. 语法示例**：`docker push [OPTIONS] NAME[:TAG]`

# 二、高级命令
docker network
---
> **1. 管理 Docker 网络。**
> 
> **2. 常用子命令**：
>> * `docker network ls`: 列出所有网络。
>> * `docker network create <network-name>`: 创建新网络。
>> * `docker network rm <network-name>`: 删除一个网络。

docker volume
---
> **1. 管理 Docker 卷。**
> 
> **2. 常用子命令**：
>> * `docker volume ls`: 列出所有卷。
>> * `docker volume create <volume-name>`: 创建新卷。
>> * `docker volume rm <volume-name>`: 删除一个卷。

docker inspect
---
> **1. 查看 Docker 的对象详细信息（如容器、镜像、网络等）。**
> 
> **2. 语法示例**：`docker inspect [OPTIONS] NAME|ID [NAME|ID...]`

docker logs
---
> **1. 查看容器日志。**
> 
> **2. 语法示例**：`docker logs [OPTIONS] CONTAINER`
> 
> **3. 常用选项**：
>> * `-f`: 跟随日志输出。

docker-compose（常用于组合多个 Docker 容器）
---
> * `docker-compose up`: 根据 `docker-compose.yml` 启动所有服务。
> * `docker-compose down`: 停止并移除容器、网络、卷。